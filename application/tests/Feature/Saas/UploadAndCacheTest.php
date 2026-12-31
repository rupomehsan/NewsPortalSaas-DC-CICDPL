<?php

namespace Tests\Feature\Saas;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Modules\Management\NewsManagement\NewsCategory\Database\Models\Model as Category;
use Tests\TenancyTestCase;

/** F2.4 — per-shop upload folders and homepage cache. */
class UploadAndCacheTest extends TenancyTestCase
{
    public function test_upload_path_is_nested_under_the_shop(): void
    {
        $a = $this->makeTenant('up-a');

        $this->assertSame('uploads/CMSManagement/Banner', tenant_upload_path('uploads/CMSManagement/Banner'));

        tenancy()->runAs($a, function () use ($a) {
            $this->assertSame("uploads/tenants/{$a->id}/CMSManagement/Banner", tenant_upload_path('uploads/CMSManagement/Banner'));
            $this->assertSame("uploads/tenants/{$a->id}", tenant_upload_path('uploads'));
            $this->assertSame("uploads/tenants/{$a->id}/x", tenant_upload_path("uploads/tenants/{$a->id}/x"));
        });
    }

    public function test_uploader_stores_files_in_the_shop_folder(): void
    {
        $a = $this->makeTenant('up-b');
        $file = UploadedFile::fake()->createWithContent('doc.pdf', "%PDF-1.4\n%%EOF\n");

        $path = tenancy()->runAs($a, fn () => uploader($file, 'uploads/SaasTest'));

        try {
            $this->assertStringStartsWith("uploads/tenants/{$a->id}/SaasTest/", $path);
            $this->assertStringNotContainsString('//', $path);
            $this->assertFileExists(public_path($path));
        } finally {
            File::deleteDirectory(public_path("uploads/tenants/{$a->id}"));
        }
    }

    /**
     * An admin write in shop A
     * shows up at once in A and never touches shop B.
     */
    public function test_admin_write_changes_only_its_own_shop_storefront(): void
    {
        $a = $this->makeTenant('cache-a', 'active', 'medium');
        $b = $this->makeTenant('cache-b', 'active', 'medium');
        $this->makeOwner($a);
        $category = tenancy()->runAs($a, fn () => Category::create(['name' => 'Old A', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Category::create(['name' => 'Hero B', 'status' => 'active']));

        $this->get($this->shopUrl($a, '/'))->assertSee('Old A')->assertDontSee('Hero B');

        // an admin write through the API (toggle to inactive) in shop A
        $token = $this->loginToken($a);
        $this->withToken($token)->postJson($this->shopUrl($a, 'api/v1/news-categories/update-status'), ['slug' => $category->fresh()->slug])
            ->assertSuccessful();

        $this->assertSame('inactive', tenancy()->runAs($a, fn () => Category::whereKey($category->id)->value('status')));
        $this->freshAuth()->withToken('')->get($this->shopUrl($a, '/'))->assertDontSee('Old A');
        $this->get($this->shopUrl($b, '/'))->assertSee('Hero B');
    }
}
