<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class AboutSeeder extends Seeder
{
    public static $model = \Modules\Management\WebsiteManagement\AboutPage\Database\Models\Model::class;

    public function run(): void
    {
        self::$model::create(['section_title' => 'সত্য খবর, সহজ ভাষায়', 'section_sub_title' => 'আমাদের সম্পর্কে', 'image' => 'saas/news/national.svg',
            'section_description' => '<p>এটি একটি ডেমো নিউজ পোর্টাল। এখানকার সব খবর, নাম আর সংখ্যা নমুনা হিসেবে বানানো।</p><p>নিজের পোর্টাল খুললে এই পাতায় আপনার প্রতিষ্ঠানের কথা লিখবেন।</p>',
            'btn_text' => 'যোগাযোগ করুন', 'btn_link' => '/contact']);
    }
}
