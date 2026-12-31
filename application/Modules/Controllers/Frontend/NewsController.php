<?php

namespace Modules\Controllers\Frontend;

use App\Support\CurrentPackage;
use App\Support\News;
use App\Support\PlainText;
use App\Support\ShopCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Modules\Management\NewsManagement\Advertisement\Database\Models\Model as Advertisement;
use Modules\Management\NewsManagement\Epaper\Database\Models\Model as Epaper;
use Modules\Management\NewsManagement\News\Database\Models\Model as Article;
use Modules\Management\NewsManagement\NewsCategory\Database\Models\Model as Category;
use Modules\Management\NewsManagement\NewsComment\Database\Models\Model as Comment;
use Modules\Management\NewsManagement\Reporter\Database\Models\Model as Reporter;
use Modules\Management\WebsiteManagement\VideoGallery\Database\Models\Model as VideoGallery;

/**
 * The website of one news portal (Pages/Themes/News). Every query is scoped to the current portal by the models.
 * Custom pages, policies and the header/footer settings come from BusinessController.
 *
 * Reporters, comments, advertisements and the e-paper belong to bigger packages: a portal that has not got them sees
 * 404 and no link, also when old rows are still there after a downgrade.
 *
 * Pages are kept for a minute only, because news can be scheduled: it must appear without anybody saving something.
 */
class NewsController extends BusinessController
{
    private const PER_PAGE = 16;
    private const MINUTE   = 60;
    public const DEFAULT_BRAND = '#b3131b';

    /** What a card needs; the full text is not loaded for lists */
    private const CARD = ['id', 'slug', 'title', 'kicker', 'news_category_id', 'reporter_id', 'cover_image', 'short_description', 'video_link', 'published_at', 'created_at', 'views'];

    /* ───────────────────────────── pages ───────────────────────────── */

    public function home()
    {
        return $this->page('Home', ShopCache::remember('news-home', self::MINUTE, function () {
            // the lead news of this week, newest first, and the latest news to fill the top block
            $top  = $this->news()->reorder()->orderByRaw("(is_lead = 'yes' and published_at >= ?) desc", [now(News::TIMEZONE)->subDays(7)->toDateTimeString()])
                ->orderByDesc('published_at')->orderByDesc('id')->limit(9)->get();
            $used = $top->pluck('id');

            $blocks = $this->mainCategories()->filter(fn ($c) => $c->show_on_home !== 'no')->take(12)
                ->map(fn ($c) => [
                    'category' => $this->categoryCard($c),
                    'news'     => $this->cardsOf($this->news()->whereIn('news_category_id', $this->withChildIds($c->id))->limit(5)),
                ])->filter(fn ($b) => count($b['news']) > 0)->values();

            return [
                'top'    => $top->map(fn ($n) => $this->newsCard($n)),
                'picks'  => $this->cardsOf($this->news()->where('is_featured', 'yes')->whereNotIn('id', $used)->limit(4)),
                'blocks' => $blocks,
                'videos' => $this->has('video-gallery') ? VideoGallery::active()->latest('id')->limit(4)->get(['id', 'title', 'source'])
                    ->map(fn ($v) => ['id' => $v->id, 'title' => $v->title, 'url' => PlainText::line($v->source)]) : [],
            ] + $this->sideLists();
        }));
    }

    public function latest(Request $request)
    {
        $date  = is_string($request->query('date')) ? $request->query('date') : '';
        $date  = preg_match('/^(\d{4})-(\d\d)-(\d\d)$/', $date, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]) ? $date : null;
        $query = $this->news()->when($date, fn ($q) => $q->whereBetween('published_at', ["$date 00:00:00", "$date 23:59:59"]));

        return $this->listing($request, $query, ['kind' => 'latest', 'date' => $date], $date ? ['date' => $date] : []);
    }

    public function search(Request $request)
    {
        $words = mb_substr(trim(is_string($request->query('q')) ? $request->query('q') : ''), 0, 100);
        $like  = '%' . addcslashes($words, '%_\\') . '%';
        $query = $this->news()->when($words === '', fn ($q) => $q->whereRaw('1 = 0'))
            ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('kicker', 'like', $like)->orWhere('tags', 'like', $like)->orWhere('short_description', 'like', $like));

        return $this->listing($request, $query, ['kind' => 'search', 'title' => $words], ['q' => $words]);
    }

    public function category(Request $request, string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        $parent   = $category->parent_id ? Category::active()->find($category->parent_id) : null;

        return $this->listing($request, $this->news()->whereIn('news_category_id', $this->withChildIds($category->id)), [
            'kind'     => 'category',
            'title'    => $category->name,
            'text'     => PlainText::line($category->description),
            'image'    => $category->image,
            'parent'   => $parent ? $this->categoryCard($parent) : null,
            'children' => Category::active()->where('parent_id', $category->id)->orderBy('display_order')->orderBy('id')->get()->map(fn ($c) => $this->categoryCard($c)),
        ]);
    }

    public function tag(Request $request, string $tag)
    {
        // tags are kept as "Dhaka, Budget": compare whole words, whatever the spaces around the commas
        $tag   = mb_substr(trim($tag), 0, 100);
        $query = $this->news()->whereRaw("find_in_set(?, replace(replace(tags, ', ', ','), ' ,', ',')) > 0", [$tag]);
        abort_unless((clone $query)->exists(), 404);

        return $this->listing($request, $query, ['kind' => 'tag', 'title' => $tag]);
    }

    public function article(string $slug)
    {
        return $this->page('Article', ShopCache::remember('news-article', self::MINUTE, function () use ($slug) {
            $n        = Article::published()->with(['newsCategoryId', 'reporterId'])->where('slug', $slug)->firstOrFail();
            $category = $n->newsCategoryId?->status === 'active' ? $n->newsCategoryId : null;
            $reporter = $this->has('reporter') && $n->reporterId?->status === 'active' ? $n->reporterId : null;
            $talk     = $this->has('news-comment') && $n->allow_comments !== 'no';
            $summary  = PlainText::line($n->short_description);
            $card     = $this->newsCard($n);

            return [
                'article' => $card + [
                    'caption'  => $n->image_caption,
                    'images'   => News::pictures($n->gallery),
                    'body'     => $n->description,
                    'location' => $n->location,
                    'source'   => $n->source,
                    'video'    => $n->video_link,
                    'tags'     => News::tags($n->tags),
                    'updated'  => $n->updated_at && $n->updated_at->diffInMinutes($n->created_at) > 5 ? $n->updated_at->toIso8601String() : null,
                    'talk'     => $talk,
                ],
                'reporter' => $reporter ? $this->reporterCard($reporter) : null,
                'comments' => $talk ? Comment::active()->where('news_id', $n->id)->where('comment_status', 'approved')->latest('id')->limit(100)->get()
                    ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'text' => PlainText::of($c->comment), 'at' => $c->created_at?->toIso8601String()]) : [],
                'related'  => $this->cardsOf($this->news()->whereKeyNot($n->id)->when($category, fn ($q) => $q->whereIn('news_category_id', $this->withChildIds($category->id)))->limit(6)),
                // what Facebook, WhatsApp and Google read (resources/views/app.blade.php)
                'seo' => [
                    'type'        => 'article',
                    'title'       => $n->meta_title ?: $n->title,
                    'description' => $n->meta_description ?: str($summary ?: PlainText::line($n->description))->limit(200)->toString(),
                    'image'       => $n->cover_image,
                    'published'   => $card['at'],
                    'modified'    => $n->updated_at?->toIso8601String(),
                    'author'      => $reporter?->name,
                    'section'     => $category?->name,
                ],
            ] + $this->sideLists();
        }, [$slug]));
    }

    /** The page calls this once per visit. Written past the model, so the website's cache is not thrown away. */
    public function countView(string $slug)
    {
        Article::published()->where('slug', $slug)->toBase()->increment('views');

        return response()->noContent();
    }

    public function sendComment(Request $request, string $slug)
    {
        $this->need('news-comment');
        $article = Article::published()->where('slug', $slug)->where(fn ($q) => $q->whereNull('allow_comments')->orWhere('allow_comments', '!=', 'no'))->firstOrFail();
        $data    = $request->validate(['name' => 'required|string|max:100', 'email' => 'nullable|email|max:150', 'comment' => 'required|string|min:2|max:2000']);

        // the hidden field is only seen by robots: they get the same answer and nothing is kept
        if (!$request->filled('website')) {
            News::newComment($article, $data);
        }

        return back();
    }

    public function reporters()
    {
        $this->need('reporter');

        return $this->page('Reporters', ShopCache::remember('news-reporters', 300, fn () => [
            'reporters' => Reporter::active()->orderByRaw('display_order is null')->orderBy('display_order')->orderBy('id')->limit(200)->get()->map(fn ($r) => $this->reporterCard($r)),
        ]));
    }

    public function reporter(Request $request, string $slug)
    {
        $this->need('reporter');
        $reporter = Reporter::active()->where('slug', $slug)->firstOrFail();

        return $this->listing($request, $this->news()->where('reporter_id', $reporter->id), ['kind' => 'reporter', 'title' => $reporter->name, 'reporter' => $this->reporterCard($reporter)]);
    }

    public function epaper(?string $slug = null)
    {
        $this->need('epaper');

        return $this->page('Epaper', ShopCache::remember('news-epaper', self::MINUTE, function () use ($slug) {
            $papers = Epaper::active()->where('edition_date', '<=', substr(News::now(), 0, 10));
            $row    = fn ($e) => ['slug' => $e->slug, 'title' => $e->title, 'date' => substr((string) $e->edition_date, 0, 10), 'cover' => $e->cover_image, 'pdf' => $e->pdf_file];
            $shown  = $slug ? (clone $papers)->where('slug', $slug)->firstOrFail() : (clone $papers)->orderByDesc('edition_date')->orderByDesc('id')->first();

            return [
                'edition'  => $shown ? $row($shown) : null,
                'editions' => (clone $papers)->orderByDesc('edition_date')->orderByDesc('id')->limit(60)->get()->map($row),
            ];
        }, [$slug]));
    }

    /** Counts the click and goes to the advertiser. Only links the portal's owner typed are ever opened. */
    public function advertisement(string $slug)
    {
        $this->need('advertisement');
        $ad = Advertisement::running()->where('slug', $slug)->whereNotNull('link')->firstOrFail();
        abort_unless(preg_match('~^https?://~i', $ad->link) === 1, 404);
        Advertisement::whereKey($ad->id)->toBase()->increment('clicks');

        return redirect()->away($ad->link);
    }

    public function customPage(string $slug)
    {
        $this->need('custom-page');

        return parent::customPage($slug);
    }

    public function infoPage(string $name)
    {
        $needs = ['videos' => 'video-gallery', 'outlets' => 'outlet'];
        if (isset($needs[$name])) {
            $this->need($needs[$name]);
        }

        return parent::infoPage($name);
    }

    public function contact()
    {
        return $this->page('Contact', []);
    }

    /** The contact form: questions, news tips, corrections. Read under Reader messages in the panel. */
    public function sendReaderMessage(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:150',
            'phone'        => ['nullable', 'required_without:email', 'string', 'max:30', 'regex:/^\+?[\d\s\-()]{6,29}$/'],
            'email'        => 'nullable|required_without:phone|email|max:150',
            'message_type' => ['nullable', Rule::in(['general', 'news_tip', 'correction', 'advertising'])],
            'message'      => 'required|string|min:5|max:3000',
        ]);
        if (!$request->filled('website')) {
            News::newMessage(['message_type' => $data['message_type'] ?? 'general'] + $data);
        }

        return back();
    }

    /* ───────────────────────────── for machines ───────────────────────────── */

    public function feed()
    {
        $xml = ShopCache::remember('news-feed', self::MINUTE, function () {
            $s     = $this->shopInfo()['settings'];
            $items = $this->news()->limit(30)->get()->map(fn ($n) => '<item><title>' . self::xml($n->title) . '</title><link>' . self::xml(url('/news/' . $n->slug)) . '</link><guid isPermaLink="true">'
                . self::xml(url('/news/' . $n->slug)) . '</guid><pubDate>' . date(DATE_RSS, strtotime(News::iso($n->published_at ?: $n->created_at))) . '</pubDate>'
                . ($n->newsCategoryId ? '<category>' . self::xml($n->newsCategoryId->name) . '</category>' : '') . '<description>' . self::xml(PlainText::line($n->short_description)) . '</description></item>')->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel><title>' . self::xml($s['site_name']) . '</title><link>' . self::xml(url('/')) . '</link><description>'
                . self::xml($s['meta_description'] ?: $s['site_name']) . '</description>' . $items . '</channel></rss>';
        }, [url('/')]);

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=utf-8']);
    }

    public function sitemap()
    {
        $xml = ShopCache::remember('news-sitemap', 300, function () {
            $row   = fn (string $path, $time = null) => '<url><loc>' . self::xml(url($path)) . '</loc>' . ($time ? '<lastmod>' . $time->toIso8601String() . '</lastmod>' : '') . '</url>';
            $links = $row('/') . $row('/latest')
                . Category::active()->get(['slug', 'updated_at'])->map(fn ($c) => $row('/category/' . $c->slug))->implode('')
                . Article::published()->orderByDesc('published_at')->limit(5000)->toBase()->get(['slug', 'updated_at'])
                    ->map(fn ($n) => $row('/news/' . $n->slug, $n->updated_at ? \Illuminate\Support\Carbon::parse($n->updated_at) : null))->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . $links . '</urlset>';
        }, [url('/')]);

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    private static function xml(?string $text): string
    {
        // control characters are not allowed in XML at all
        return htmlspecialchars(preg_replace('/[^\P{C}\t\n\r]/u', '', (string) $text), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /* ───────────────────────────── helpers ───────────────────────────── */

    protected function page(string $name, array $props)
    {
        return Inertia::render("Themes/News/$name", $props + ['shop' => $this->shopInfo()]);
    }

    protected function shopInfo(): array
    {
        $info = ShopCache::remember('news-info', 600, function () {
            $info = parent::shopInfo();
            $info['theme']['brand'] = $info['theme']['brand'] === parent::DEFAULT_BRAND ? self::DEFAULT_BRAND : $info['theme']['brand'];
            $closed         = array_keys(array_filter(['videos' => !$this->has('video-gallery'), 'outlets' => !$this->has('outlet'), 'faq' => true, 'shipping' => true, 'returns' => true]));
            $info['info']   = array_values(array_diff($info['info'], $closed));
            $info['pages']  = $this->has('custom-page') ? $info['pages'] : [];
            $children       = Category::active()->whereNotNull('parent_id')->orderBy('display_order')->orderBy('id')->get()->groupBy('parent_id');
            $info['menu']   = $this->mainCategories()->filter(fn ($c) => $c->show_in_menu !== 'no')->take(20)
                ->map(fn ($c) => $this->categoryCard($c) + ['children' => ($children[$c->id] ?? collect())->filter(fn ($x) => $x->show_in_menu !== 'no')->map(fn ($x) => $this->categoryCard($x))->values()])->values();
            $info['has_reporters'] = $this->has('reporter') && Reporter::active()->exists();
            $info['has_epaper']    = $this->has('epaper') && Epaper::active()->exists();
            unset($info['categories'], $info['popup'], $info['has_blog']);

            return $info;
        });

        // these two start and stop by the clock
        return $info + ShopCache::remember('news-now', self::MINUTE, fn () => [
            'breaking' => $this->news()->where('is_breaking', 'yes')->where('published_at', '>=', now(News::TIMEZONE)->subDays(2)->toDateTimeString())->limit(8)->get()->map(fn ($n) => ['slug' => $n->slug, 'title' => $n->title]),
            'ads'      => $this->has('advertisement') ? (object) Advertisement::running()->orderByRaw('display_order is null')->orderBy('display_order')->orderBy('id')->limit(60)->get()
                ->map(fn ($a) => ['slug' => $a->slug, 'title' => $a->title, 'image' => $a->image, 'linked' => (bool) $a->link, 'placement' => $a->placement])->groupBy('placement')->all() : (object) [],
        ]);
    }

    /** Is this module in the portal's package? */
    private function has(string $module): bool
    {
        return CurrentPackage::allows($module . '-view');
    }

    private function need(string $module): void
    {
        abort_unless($this->has($module), 404);
    }

    /** Published news, newest first */
    private function news(): Builder
    {
        return Article::published()->select(self::CARD)->with(['newsCategoryId', 'reporterId'])->orderByDesc('published_at')->orderByDesc('id');
    }

    private function listing(Request $request, Builder $query, array $about, array $keep = [])
    {
        $rows = $query->paginate(self::PER_PAGE)->setPath('/' . implode('/', array_map('rawurlencode', $request->segments())))->appends($keep);

        return $this->page('List', [
            'about' => $about,
            'news'  => ShopCache::plain($rows->through(fn ($n) => $this->newsCard($n))),
            'seo'   => ['title' => $about['title'] ?? null, 'description' => $about['text'] ?? null, 'image' => $about['image'] ?? null],
        ] + ShopCache::remember('news-side', self::MINUTE, fn () => $this->sideLists()));
    }

    private function sideLists(): array
    {
        $week = now(News::TIMEZONE)->subDays(7)->toDateTimeString();

        return [
            'newest'  => $this->cardsOf($this->news()->limit(8)),
            'popular' => $this->cardsOf($this->news()->reorder()->orderByRaw('published_at >= ? desc', [$week])->orderByDesc('views')->orderByDesc('published_at')->limit(8)),
        ];
    }

    private function cardsOf(Builder $query): Collection
    {
        return $query->get()->toBase()->map(fn ($n) => $this->newsCard($n));
    }

    private function newsCard(Article $n): array
    {
        $category = $n->newsCategoryId?->status === 'active' ? $n->newsCategoryId : null;

        return [
            'slug'     => $n->slug,
            'title'    => $n->title,
            'kicker'   => $n->kicker,
            'image'    => $n->cover_image,
            'summary'  => str(PlainText::line($n->short_description))->limit(220)->toString(),
            'has_video'=> (bool) $n->video_link,
            'category' => $category ? $this->categoryCard($category) : null,
            'by'       => $this->has('reporter') && $n->reporterId?->status === 'active' ? $n->reporterId->name : null,
            'at'       => News::iso($n->published_at) ?? $n->created_at?->toIso8601String(),
            'views'    => (int) $n->views,
        ];
    }

    private function categoryCard(Category $c): array
    {
        return ['slug' => $c->slug, 'name' => $c->name, 'color' => preg_match('/^#[0-9a-f]{6}$/i', (string) $c->color) ? $c->color : null];
    }

    private function reporterCard(Reporter $r): array
    {
        return ['slug' => $r->slug, 'name' => $r->name, 'designation' => $r->designation, 'photo' => $r->photo, 'email' => $r->email, 'bio' => PlainText::line($r->bio), 'facebook' => $r->facebook, 'twitter' => $r->twitter];
    }

    /** @return Collection<int, Category> */
    private function mainCategories(): Collection
    {
        return Category::active()->whereNull('parent_id')->orderByRaw('display_order is null')->orderBy('display_order')->orderBy('id')->get()->toBase();
    }

    /** The category and the ones under it. @return int[] */
    private function withChildIds(int $id): array
    {
        return [$id, ...Category::active()->where('parent_id', $id)->pluck('id')->all()];
    }
}
