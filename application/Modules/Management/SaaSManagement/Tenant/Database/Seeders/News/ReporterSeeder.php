<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class ReporterSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\Reporter\Database\Models\Model::class;

    public function run(): void
    {
        foreach ([['নমুনা রিপোর্টার ১', 'জ্যেষ্ঠ প্রতিবেদক'], ['নমুনা রিপোর্টার ২', 'ক্রীড়া প্রতিবেদক'], ['নমুনা রিপোর্টার ৩', 'প্রযুক্তি প্রতিবেদক']] as $i => [$name, $job]) {
            self::$model::create(['name' => $name, 'designation' => $job, 'email' => 'reporter' . ($i + 1) . '@example.com', 'bio' => 'ডেমোর জন্য বানানো পরিচিতি।', 'display_order' => $i + 1]);
        }
    }
}
