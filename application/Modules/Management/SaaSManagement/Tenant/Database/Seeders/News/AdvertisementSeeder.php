<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class AdvertisementSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\Advertisement\Database\Models\Model::class;

    public function run(): void
    {
        foreach (['header' => 'wide', 'home' => 'wide', 'article' => 'wide', 'sidebar' => 'box'] as $place => $shape) {
            self::$model::create(['title' => "নমুনা বিজ্ঞাপন ($place)", 'placement' => $place, 'image' => "saas/news/ad-$shape.svg", 'display_order' => 1]);
        }
    }
}
