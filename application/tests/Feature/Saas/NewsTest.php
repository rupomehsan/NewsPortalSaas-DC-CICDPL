<?php

namespace Tests\Feature\Saas;

use App\Support\AdminBell;
use App\Support\News;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Modules\Management\NewsManagement\Advertisement\Database\Models\Model as Advertisement;
use Modules\Management\NewsManagement\Epaper\Database\Models\Model as Epaper;
use Modules\Management\NewsManagement\News\Database\Models\Model as Article;
use Modules\Management\NewsManagement\News\Others\ImportJob;
use Modules\Management\NewsManagement\NewsCategory\Database\Models\Model as Category;
use Modules\Management\NewsManagement\NewsComment\Database\Models\Model as Comment;
use Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model as ReaderMessage;
use Modules\Management\NewsManagement\Reporter\Database\Models\Model as Reporter;
use Tests\TenancyTestCase;

/** News, reporters, comments, ads and messages of a portal: its own website, its own package, nobody else's data. */
class NewsTest extends TenancyTestCase
{
    private function article($tenant, array $data = []): Article
    {
        return tenancy()->runAs($tenant, fn () => Article::create($data + ['title' => 'Bridge opens', 'news_status' => 'published', 'published_at' => now(News::TIMEZONE)->subHour()->toDateTimeString(), 'status' => 'active'])->fresh());
    }

    private function ownerToken($tenant): string
    {
        $this->makeOwner($tenant);

        return $this->loginToken($tenant);
    }

    private function api($tenant, string $path = ''): string
    {
        return $this->shopUrl($tenant, 'api/v1/news' . $path);
    }

    public function test_website_shows_only_its_own_published_news(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        $own    = $this->article($a);
        $hidden = [
            $this->article($b, ['title' => 'Foreign story']),
            $this->article($a, ['title' => 'Draft story', 'news_status' => 'draft']),
            $this->article($a, ['title' => 'Review story', 'news_status' => 'review']),
            $this->article($a, ['title' => 'Later story', 'published_at' => now(News::TIMEZONE)->addHour()->toDateTimeString()]),
            $this->article($a, ['title' => 'Switched off story', 'status' => 'inactive']),
        ];

        $this->get($this->shopUrl($a, 'news/' . $own->slug))->assertOk()->assertSee('Bridge opens');
        foreach ($hidden as $row) {
            $this->get($this->shopUrl($a, 'news/' . $row->slug))->assertNotFound();
        }
        foreach (['/', 'latest', 'feed', 'sitemap.xml', 'search?q=story', 'search?q=Bridge'] as $path) {
            $page = $this->get($this->shopUrl($a, $path))->assertOk();
            foreach ($hidden as $row) {
                $page->assertDontSee($row->title)->assertDontSee($row->slug);
            }
        }
        $this->get($this->shopUrl($a, 'feed'))->assertSee('Bridge opens');
    }

    public function test_scheduled_news_appears_at_its_time_also_with_the_cache_on(): void
    {
        config(['cache.shop_enabled' => true]);
        $a = $this->makeTenant('news-a');
        $n = $this->article($a, ['published_at' => now(News::TIMEZONE)->addMinutes(10)->toDateTimeString()]);
        $this->get($this->shopUrl($a, 'latest'))->assertDontSee('Bridge opens');
        $this->travel(12)->minutes();
        $this->get($this->shopUrl($a, 'latest'))->assertSee('Bridge opens');
        $this->get($this->shopUrl($a, 'news/' . $n->slug))->assertOk();
    }

    public function test_category_tag_day_and_odd_addresses(): void
    {
        $a = $this->makeTenant('news-a');
        [$main, $child] = tenancy()->runAs($a, function () {
            $main = Category::create(['name' => 'Sport']);

            return [$main->fresh(), Category::create(['name' => 'Cricket', 'parent_id' => $main->id])->fresh()];
        });
        $this->article($a, ['title' => 'Last over', 'news_category_id' => $child->id, 'tags' => 'Cricket, ঢাকা']);
        $this->article($a, ['title' => 'Old budget', 'tags' => 'Money', 'published_at' => '2026-01-05 10:00:00']);

        $this->get($this->shopUrl($a, 'category/' . $main->slug))->assertOk()->assertSee('Last over');
        $this->get($this->shopUrl($a, 'tag/' . rawurlencode('ঢাকা')))->assertOk()->assertSee('Last over');
        $this->get($this->shopUrl($a, 'tag/Crick'))->assertNotFound();
        $day = $this->get($this->shopUrl($a, 'latest?date=2026-01-05'))->assertOk()->viewData('page')['props']['news']['data'];
        $this->assertSame(['Old budget'], array_column($day, 'title'));
        foreach (['latest?date=2026-99-99', 'latest?date[]=x', 'search?q[]=x', 'search', 'latest?page=zz'] as $path) {
            $this->get($this->shopUrl($a, $path))->assertOk();
        }
    }

    public function test_a_shared_link_shows_the_news_itself(): void
    {
        $a = $this->makeTenant('news-a');
        $n = $this->article($a, ['title' => 'He said "yes"', 'short_description' => '<p>Short words</p>', 'cover_image' => 'uploads/x.jpg']);
        $html = $this->get($this->shopUrl($a, 'news/' . $n->slug))->assertOk()->getContent();
        $this->assertMatchesRegularExpression('~<meta property="og:title"\s+content="He said &quot;yes&quot;~', $html);
        $this->assertMatchesRegularExpression('~<meta property="og:image"\s+content="[^"]*/uploads/x.jpg"~', $html);
        $this->assertMatchesRegularExpression('~<meta property="og:type"\s+content="article"~', $html);
        $this->assertStringContainsString('content="Short words"', $html);
    }

    public function test_pages_of_a_closed_module_are_not_there(): void
    {
        [$basic, $pro] = [$this->makeTenant('news-basic', 'active', 'basic'), $this->makeTenant('news-pro')];
        foreach (['reporters', 'epaper'] as $path) {
            $this->get($this->shopUrl($basic, $path))->assertNotFound();
            $this->get($this->shopUrl($pro, $path))->assertOk();
        }
        $n = $this->article($basic);
        $this->post($this->shopUrl($basic, "news/{$n->slug}/comment"), ['name' => 'A', 'comment' => 'Hello'])->assertNotFound();
        foreach (['/shop', '/cart', '/checkout', '/blog', '/properties'] as $path) {
            $this->get($this->shopUrl($pro, $path))->assertNotFound();
        }
    }

    public function test_only_someone_who_may_publish_puts_news_online(): void
    {
        $a = $this->makeTenant('news-a', 'active', 'medium');
        $this->makeStaff($a, ['news-view', 'news-create', 'news-edit', 'news-details'], 'writer@shop.test');
        $this->makeStaff($a, ['news-view', 'news-create', 'news-edit', 'news-publish'], 'editor@shop.test');
        $writer = $this->loginToken($a, 'writer@shop.test');
        $editor = $this->freshAuth()->loginToken($a, 'editor@shop.test');

        $slug = $this->freshAuth()->withToken($writer)->postJson($this->api($a, '/store'), ['title' => 'By a writer', 'news_status' => 'published'])
            ->assertStatus(201)->assertJsonPath('data.news_status', 'review')->json('data.slug');
        $this->get($this->shopUrl($a, 'news/' . $slug))->assertNotFound();

        $this->freshAuth()->withToken($writer)->postJson($this->api($a, "/update/$slug"), ['news_status' => 'published'])->assertStatus(201);
        $this->assertSame('review', tenancy()->runAs($a, fn () => Article::where('slug', $slug)->value('news_status')));

        $this->freshAuth()->withToken($editor)->postJson($this->api($a, "/update/$slug"), ['news_status' => 'published'])->assertStatus(201);
        $this->get($this->shopUrl($a, 'news/' . $slug))->assertOk();

        // and once it is online, a writer cannot change or hide it
        $this->freshAuth()->withToken($writer)->postJson($this->api($a, "/update/$slug"), ['title' => 'Changed'])->assertForbidden();
        $this->freshAuth()->withToken($writer)->postJson($this->api($a, '/update-status'), ['slug' => $slug])->assertForbidden();
        $this->assertSame('By a writer', tenancy()->runAs($a, fn () => Article::where('slug', $slug)->value('title')));
    }

    public function test_the_form_checks_its_boxes_and_foreign_rows(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        $foreign = tenancy()->runAs($b, fn () => Category::create(['name' => 'Theirs']));
        [$main, $child] = tenancy()->runAs($a, fn () => [$m = Category::create(['name' => 'Main']), Category::create(['name' => 'Child', 'parent_id' => $m->id])]);
        $token = $this->ownerToken($a);

        $this->withToken($token)->postJson($this->api($a, '/store'), ['kicker' => 'x'])->assertStatus(422);
        $this->withToken($token)->postJson($this->api($a, '/store'), ['title' => 'X', 'news_category_id' => $foreign->id])->assertStatus(422);
        $this->withToken($token)->postJson($this->api($a, '/store'), ['title' => 'X', 'video_link' => 'javascript:alert(1)'])->assertStatus(422);
        // a category goes under a main category only, never under itself
        $cat = $this->shopUrl($a, 'api/v1/news-categories');
        $this->withToken($token)->postJson("$cat/store", ['name' => 'Deep', 'parent_id' => $child->id])->assertStatus(422);
        $this->withToken($token)->postJson("$cat/update/{$main->fresh()->slug}", ['parent_id' => $main->id])->assertStatus(422);

        $data = $this->withToken($token)->postJson($this->api($a, '/store'), ['title' => 'Good', 'news_status' => 'published', 'news_category_id' => $child->id])->assertStatus(201)->json('data');
        $this->assertNotEmpty($data['published_at']);          // published without a time means now
        $this->withToken($token)->postJson($this->api($a, '/update/' . $data['slug']), ['published_at' => '2026-05-01T08:30'])->assertStatus(201)->assertJsonPath('data.published_at', '2026-05-01 08:30:00');
        $this->withToken($token)->getJson($this->api($a, '/' . $foreign->slug))->assertNotFound();
    }

    public function test_pictures_are_saved_kept_and_removed(): void
    {
        $a     = $this->makeTenant('news-a');
        $token = $this->ownerToken($a);
        $post  = fn (string $path, array $data) => $this->withToken($token)->post($this->api($a, $path), $data, ['Accept' => 'application/json']);
        $row   = $post('/store', ['title' => 'With pictures', 'cover_image' => UploadedFile::fake()->image('a.jpg'), 'gallery_present' => 1, 'gallery' => [UploadedFile::fake()->image('b.png'), UploadedFile::fake()->image('c.png')]])->assertStatus(201)->json('data');
        $this->assertFileExists(public_path($row['cover_image']));
        $gallery = News::pictures($row['gallery']);
        $this->assertCount(2, $gallery);

        $row = $post('/update/' . $row['slug'], ['title' => 'Same', 'gallery_present' => 1, 'gallery_kept' => [$gallery[1], '/etc/passwd']])->json('data');
        $this->assertNotNull($row['cover_image']);
        $this->assertSame([$gallery[1]], News::pictures($row['gallery']));
        $this->assertNull($post('/update/' . $row['slug'], ['cover_image_clear' => 1])->json('data.cover_image'));

        file_put_contents($tmp = tempnam(sys_get_temp_dir(), 'up'), '<?php echo 1;');
        $post('/store', ['title' => 'Bad', 'cover_image' => new UploadedFile($tmp, 'x.png', 'image/png', null, true)])->assertStatus(422);
    }

    public function test_a_comment_waits_for_approval(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        $n    = $this->article($a);
        $url  = $this->shopUrl($a, "news/{$n->slug}/comment");
        $page = $this->shopUrl($a, 'news/' . $n->slug);

        $this->post($url, [])->assertSessionHasErrors(['name', 'comment']);
        $this->post($url, ['name' => 'Bot', 'comment' => 'Buy this', 'website' => 'http://spam.test']);
        $this->assertSame(0, tenancy()->runAs($a, fn () => Comment::count()));

        $this->post($url, ['name' => 'Rahim', 'comment' => 'Good <script>alert(1)</script> news'])->assertSessionHasNoErrors();
        $c = tenancy()->runAs($a, fn () => Comment::first());
        $this->assertSame(['pending', $n->id], [$c->comment_status, (int) $c->news_id]);
        $this->assertStringNotContainsString('<script', $c->comment);      // the panel shows it in an HTML editor
        $this->assertTrue(DB::table('admin_notifications')->where('tenant_id', $a->id)->where('type', AdminBell::COMMENT)->exists());
        $this->get($page)->assertDontSee('Rahim');

        tenancy()->runAs($a, fn () => $c->update(['comment_status' => 'approved']));
        $this->get($page)->assertSee('Rahim');
        $this->post($this->shopUrl($b, "news/{$n->slug}/comment"), ['name' => 'X', 'comment' => 'Hello'])->assertNotFound();

        tenancy()->runAs($a, fn () => $n->update(['allow_comments' => 'no']));
        $this->post($url, ['name' => 'Karim', 'comment' => 'Late'])->assertNotFound();
        $this->get($page)->assertDontSee('Rahim');
    }

    public function test_a_reader_message_rings_the_bell_of_its_own_portal(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        [$tokenA, $tokenB] = [$this->ownerToken($a), $this->freshAuth()->ownerToken($b)];
        $this->post($this->shopUrl($a, 'message'), ['name' => 'Karim', 'message' => 'A road is broken'])->assertSessionHasErrors(['phone', 'email']);
        $this->post($this->shopUrl($a, 'message'), ['name' => 'Karim', 'phone' => '01700000000', 'message' => 'A road is broken', 'message_type' => 'news_tip'])->assertSessionHasNoErrors();

        $this->assertSame([1, 0], [tenancy()->runAs($a, fn () => ReaderMessage::count()), tenancy()->runAs($b, fn () => ReaderMessage::count())]);
        $item = $this->freshAuth()->withToken($tokenA)->getJson($this->shopUrl($a, 'api/v1/notifications'))->assertOk()->assertJsonPath('data.unread', 1)->json('data.items.0');
        $this->assertSame(AdminBell::READER_MESSAGE, $item['type']);
        $this->freshAuth()->withToken($tokenA)->getJson($this->shopUrl($a, 'api/v1/reader-messages/' . $item['target']))->assertOk()->assertJsonPath('data.name', 'Karim');
        $this->freshAuth()->withToken($tokenB)->getJson($this->shopUrl($b, 'api/v1/notifications'))->assertOk()->assertJsonPath('data.unread', 0);
    }

    public function test_views_are_counted_without_dropping_the_cache(): void
    {
        config(['cache.shop_enabled' => true]);
        $a = $this->makeTenant('news-a');
        $n = $this->article($a);
        $this->get($this->shopUrl($a, 'latest'));
        $version = cache()->get('t' . $a->id . ':cache-version');
        $this->post($this->shopUrl($a, "news/{$n->slug}/view"))->assertNoContent();
        $this->post($this->shopUrl($a, 'news/nothing/view'))->assertNoContent();
        $this->assertSame(1, (int) DB::table('news')->where('id', $n->id)->value('views'));
        $this->assertSame($version, cache()->get('t' . $a->id . ':cache-version'));
        $this->assertEquals($n->updated_at, tenancy()->runAs($a, fn () => $n->fresh()->updated_at));
    }

    public function test_an_ad_runs_on_its_days_and_counts_clicks(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        $today = substr(News::now(), 0, 10);
        $make  = fn (array $d) => tenancy()->runAs($a, fn () => Advertisement::create($d + ['title' => 'Ad', 'placement' => 'header', 'image' => 'uploads/ad.jpg', 'link' => 'https://example.com/x', 'status' => 'active'])->fresh());
        $on    = $make(['start_date' => $today, 'end_date' => $today]);
        $over  = $make(['end_date' => date('Y-m-d', strtotime("$today -1 day"))]);
        $ads   = fn ($t) => $this->get($this->shopUrl($t, '/'))->viewData('page')['props']['shop']['ads'];

        $this->assertSame([$on->slug], array_column($ads($a)['header'], 'slug'));
        $this->assertEmpty((array) $ads($b));
        $this->get($this->shopUrl($a, 'ad/' . $on->slug))->assertRedirect('https://example.com/x');
        $this->get($this->shopUrl($a, 'ad/' . $over->slug))->assertNotFound();
        $this->get($this->shopUrl($b, 'ad/' . $on->slug))->assertNotFound();
        $this->assertSame(1, (int) DB::table('advertisements')->where('id', $on->id)->value('clicks'));
    }

    public function test_an_epaper_of_tomorrow_is_not_shown_today(): void
    {
        $a     = $this->makeTenant('news-a');
        $today = substr(News::now(), 0, 10);
        tenancy()->runAs($a, function () use ($today) {
            Epaper::create(['title' => 'Today paper', 'edition_date' => $today, 'status' => 'active']);
            Epaper::create(['title' => 'Tomorrow paper', 'edition_date' => date('Y-m-d', strtotime("$today +1 day")), 'status' => 'active']);
        });
        $this->get($this->shopUrl($a, 'epaper'))->assertOk()->assertSee('Today paper')->assertDontSee('Tomorrow paper');
    }

    public function test_an_import_never_writes_into_another_portal_or_publishes(): void
    {
        [$a, $b] = [$this->makeTenant('news-a'), $this->makeTenant('news-b')];
        tenancy()->runAs($a, fn () => (new ImportJob([['From a list', (string) $b->id, 'published'], ['too', 'short']], ['title', 'tenant_id', 'news_status']))->handle());
        $rows = DB::table('news')->whereIn('tenant_id', [$a->id, $b->id])->get(['tenant_id', 'title', 'news_status']);
        $this->assertCount(1, $rows);
        $this->assertSame([$a->id, 'From a list', 'draft'], [(int) $rows[0]->tenant_id, $rows[0]->title, $rows[0]->news_status]);
    }

    public function test_dashboard_and_roles_follow_the_package(): void
    {
        [$basic, $medium] = [$this->makeTenant('news-basic', 'active', 'basic'), $this->makeTenant('news-medium', 'active', 'medium')];
        $this->article($basic);
        tenancy()->runAs($basic, fn () => Reporter::create(['name' => 'R', 'status' => 'active']));
        $this->withToken($this->ownerToken($basic))->getJson($this->shopUrl($basic, 'api/v1/get-all-dashboard-data'))
            ->assertOk()->assertJsonPath('data.news.published', 1)->assertJsonMissingPath('data.reporters')->assertJsonMissingPath('data.comments');

        $rows = collect($this->freshAuth()->withToken($this->ownerToken($medium))->getJson($this->shopUrl($medium, 'api/v1/permissions'))->assertOk()->json('data'));
        $this->assertSame(['Dashboard', 'News', 'Readers and ads', 'Website', 'User Management', 'Settings', 'Billing & plan'], $rows->pluck('group')->unique()->values()->all());
        $this->assertTrue($rows->contains('slug', 'news-publish'));

        $this->makeStaff($medium, ['reader-message-view']);
        $token = $this->freshAuth()->loginToken($medium, 'staff@shop.test');
        $this->freshAuth()->withToken($token)->getJson($this->shopUrl($medium, 'api/v1/reader-messages'))->assertOk();
        $this->freshAuth()->withToken($token)->getJson($this->api($medium))->assertForbidden();
    }

    public function test_a_new_empty_portal_opens_every_page(): void
    {
        $a = $this->makeTenant('news-a');
        foreach (['/', 'latest', 'search', 'reporters', 'epaper', 'contact', 'feed', 'sitemap.xml'] as $path) {
            $this->get($this->shopUrl($a, $path))->assertOk();
        }
    }
}
