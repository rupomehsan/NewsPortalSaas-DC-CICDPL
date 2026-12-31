<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class VideoSeeder extends Seeder
{
    public static $model = \Modules\Management\WebsiteManagement\VideoGallery\Database\Models\Model::class;

    public function run(): void
    {
        // Open films of the Blender Foundation (Creative Commons)
        foreach (['Big Buck Bunny (নমুনা ভিডিও)' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'Sintel (নমুনা ভিডিও)' => 'https://www.youtube.com/watch?v=eRsGyueVLvQ'] as $title => $link) {
            self::$model::create(['title' => $title, 'source' => $link]);
        }
    }
}
