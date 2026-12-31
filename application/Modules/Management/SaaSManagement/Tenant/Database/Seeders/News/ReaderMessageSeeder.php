<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class ReaderMessageSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model::class;

    public function run(): void
    {
        foreach ([
            ['নমুনা পাঠক ১', 'news_tip', 'new', 'আমাদের এলাকার রাস্তার কাজ তিন মাস ধরে বন্ধ। একটা প্রতিবেদন করলে ভালো হয়।'],
            ['নমুনা পাঠক ২', 'correction', 'seen', 'গতকালের খবরে একটা তারিখ ভুল আছে মনে হচ্ছে।'],
            ['নমুনা পাঠক ৩', 'advertising', 'new', 'আপনাদের ওয়েবসাইটে বিজ্ঞাপন দিতে চাই। দাম জানাবেন।'],
        ] as $i => [$name, $type, $status, $text]) {
            self::$model::create(['name' => $name, 'phone' => '0180000000' . ($i + 1), 'message_type' => $type, 'message_status' => $status, 'message' => $text]);
        }
    }
}
