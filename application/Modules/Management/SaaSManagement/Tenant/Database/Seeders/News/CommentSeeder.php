<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class CommentSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\NewsComment\Database\Models\Model::class;

    public function run(): void
    {
        $news = \Modules\Management\NewsManagement\News\Database\Models\Model::published()->orderBy('id')->limit(3)->pluck('id');
        foreach ([['নমুনা পাঠক ১', 'approved', 'ভালো উদ্যোগ। কাজটা সময়মতো শেষ হলে সবার উপকার হবে।'], ['নমুনা পাঠক ২', 'approved', 'বিস্তারিত তথ্যের জন্য ধন্যবাদ।'], ['নমুনা পাঠক ৩', 'pending', 'এই বিষয়ে আরও খবর চাই।']] as $i => [$name, $status, $text]) {
            self::$model::create(['news_id' => $news[$i === 1 ? 0 : $i] ?? null, 'name' => $name, 'comment' => $text, 'comment_status' => $status]);
        }
    }
}
