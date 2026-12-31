<?php

namespace Tests\Feature\Saas;

use Modules\Management\SaaSManagement\PlatformGuide\Database\Models\Model as Guide;
use Tests\TenancyTestCase;

/** Instructions and videos: written by the platform owner, read by the shops of the chosen packages. */
class PlatformGuideTest extends TenancyTestCase
{
    public function test_every_package_starts_with_guides_in_both_languages(): void
    {
        foreach (['basic', 'medium', 'pro'] as $package) {
            $guides = Guide::forPackage($package)->get();
            $this->assertGreaterThan(5, $guides->count(), $package);
            foreach ($guides as $g) {
                $this->assertContains($g->section, Guide::SECTIONS);
                $this->assertNotEmpty($g->title['bn'] && $g->title['en'] && $g->body['bn'] && $g->body['en'], (string) $g->id);
            }
        }
    }

    public function test_owner_writes_and_only_the_chosen_packages_read(): void
    {
        $token = $this->platformToken();
        $api   = fn ($method, $path, $body = []) => $this->freshAuth()->withToken($token)->json($method, $this->platformUrl($path), $body);
        $body  = ['section' => 'product', 'title' => ['bn' => 'পরীক্ষার ভিডিও', 'en' => ''], 'body' => ['bn' => '', 'en' => ''], 'packages' => ['medium', 'pro'], 'is_published' => true];

        $api('POST', 'guides', $body)->assertStatus(422)->assertJsonValidationErrors('video_url');
        $api('POST', 'guides', ['packages' => []] + $body)->assertStatus(422)->assertJsonValidationErrors('packages');
        $api('POST', 'guides', ['video_url' => 'javascript:alert(1)'] + $body)->assertStatus(422)->assertJsonValidationErrors('video_url');
        $id = $api('POST', 'guides', ['video_url' => 'https://youtu.be/abcdefghijk'] + $body)->assertCreated()->json('data.id');
        $api('GET', 'guides?status=medium&search=' . urlencode('পরীক্ষার'))->assertOk()->assertJsonPath('data.total', 1);

        $tokens = [];
        foreach (['basic', 'medium', 'pro'] as $package) {
            $shop = $this->makeTenant("guide-$package", 'active', $package);
            $this->makeOwner($shop);
            $tokens[$package] = [$shop, $this->loginToken($shop)];
        }
        $sees = fn ($package) => collect($this->freshAuth()->withToken($tokens[$package][1])->getJson($this->shopUrl($tokens[$package][0], 'api/v1/saas/guides'))->assertOk()->json('data'))->contains('id', $id);
        $this->assertSame([false, true, true], [$sees('basic'), $sees('medium'), $sees('pro')]);

        $api('PUT', "guides/$id", ['video_url' => 'https://youtu.be/abcdefghijk', 'is_published' => false] + $body)->assertOk();
        $this->assertFalse($sees('pro'), 'hidden');
        $api('DELETE', "guides/$id")->assertOk();
        $this->assertNull(Guide::find($id));

        // a shop cannot write them, a stranger cannot read them
        [$shop, $shopToken] = $tokens['pro'];
        $this->freshAuth()->withToken($shopToken)->postJson($this->platformUrl('guides'), $body)->assertUnauthorized();
        $this->flushHeaders()->freshAuth()->getJson($this->shopUrl($shop, "api/v1/saas/guides"))->assertUnauthorized();
    }
}
