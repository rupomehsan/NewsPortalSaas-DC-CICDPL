<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class EpaperSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\Epaper\Database\Models\Model::class;

    public function run(): void
    {
        foreach ([0, 1, 2] as $days) {
            $date = now(\App\Support\News::TIMEZONE)->subDays($days)->toDateString();
            self::$model::create(['title' => 'নমুনা সংখ্যা', 'edition_date' => $date, 'cover_image' => 'saas/news/epaper.svg', 'pdf_file' => 'saas/news/epaper-sample.pdf']);
        }
    }
}
