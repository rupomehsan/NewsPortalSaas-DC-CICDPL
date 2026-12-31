<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Seeders\News;

use Illuminate\Database\Seeder;

/** Example content of our own demo websites. A real customer starts empty. */
class ArticleSeeder extends Seeder
{
    public static $model = \Modules\Management\NewsManagement\News\Database\Models\Model::class;

    public function run(): void
    {
        $categories = \Modules\Management\NewsManagement\NewsCategory\Database\Models\Model::pluck('id', 'name');
        $reporters  = \Modules\Management\NewsManagement\Reporter\Database\Models\Model::orderBy('id')->pluck('id');
        $time       = now(\App\Support\News::TIMEZONE);

        // Invented for the demo: no real people, places or events
        foreach ([
            // title, category, picture, summary, tags, kind
            ['নতুন সেতুর কাজ শেষের পথে, আগামী মাসে খুলতে পারে', 'জাতীয়', 'national', 'দুই পারের মানুষের দীর্ঘ অপেক্ষা ফুরাচ্ছে। এখন চলছে বাতি আর রেলিং বসানোর কাজ।', 'সেতু, যোগাযোগ', 'lead'],
            ['শহরের তিন সড়কে চালু হচ্ছে বাইসাইকেলের আলাদা লেন', 'রাজধানী', 'city', 'পরীক্ষামূলকভাবে ছয় মাস চলবে। ফল ভালো হলে অন্য সড়কেও হবে।', 'সড়ক, পরিবেশ', 'breaking'],
            ['গ্রামের পাঠাগারে এক বছরে পাঠক বেড়ে তিন গুণ', 'সারাদেশ', 'education', 'বইয়ের সঙ্গে যোগ হয়েছে পড়ার আড্ডা আর শিশুদের গল্পের আসর।', 'পাঠাগার, বই', ''],
            ['ছোট উদ্যোক্তাদের জন্য সহজ ঋণের নতুন কর্মসূচি', 'অর্থনীতি', 'economy', 'কাগজপত্র কম লাগবে, আবেদন করা যাবে মোবাইল থেকেই।', 'ব্যবসা, ঋণ', 'breaking'],
            ['সবজির বাজারে স্বস্তি, কমেছে শীতের সবজির দাম', 'অর্থনীতি', 'economy', 'সরবরাহ বাড়ায় এক সপ্তাহে বেশির ভাগ সবজির দাম কমেছে।', 'বাজার, সবজি', ''],
            ['জলবায়ু সম্মেলনে উপকূল রক্ষায় যৌথ তহবিলের প্রস্তাব', 'আন্তর্জাতিক', 'world', 'তহবিলের বড় অংশ যাবে বাঁধ, আশ্রয়কেন্দ্র আর আগাম সতর্কতার কাজে।', 'জলবায়ু, উপকূল', 'feature'],
            ['দুই দেশের মধ্যে নতুন রেল যোগাযোগের আলোচনা', 'আন্তর্জাতিক', 'world', 'যাত্রী আর পণ্য, দুই ধরনের ট্রেন চালানোর কথা ভাবা হচ্ছে।', 'রেল', ''],
            ['শেষ ওভারের নাটকে জয় পেল স্বাগতিক দল', 'ক্রিকেট', 'sports', 'শেষ ছয় বলে দরকার ছিল এগারো রান। গ্যালারি তখন দাঁড়িয়ে।', 'ক্রিকেট', 'breaking'],
            ['জেলা ফুটবলের ফাইনালে মুখোমুখি দুই পুরোনো প্রতিদ্বন্দ্বী', 'ফুটবল', 'sports', 'শুক্রবার বিকেলে মাঠে নামছে দুই দল। টিকিট বিক্রি শুরু।', 'ফুটবল', ''],
            ['স্কুলের মাঠে মেয়েদের হ্যান্ডবল, দর্শকে ভরা গ্যালারি', 'খেলা', 'sports', 'বারোটি স্কুল নিয়ে চলছে সপ্তাহব্যাপী টুর্নামেন্ট।', 'হ্যান্ডবল, স্কুল', 'feature'],
            ['কৃষকের জন্য বাংলায় আবহাওয়ার অ্যাপ বানাল শিক্ষার্থীরা', 'প্রযুক্তি', 'tech', 'ইন্টারনেট না থাকলেও এসএমএসে মিলবে তিন দিনের পূর্বাভাস।', 'অ্যাপ, কৃষি', 'feature'],
            ['পুরোনো ফোন কী করবেন: ফেলে না দিয়ে পাঁচ উপায়', 'প্রযুক্তি', 'tech', 'ঘরের ক্যামেরা থেকে গানের বাক্স, পুরোনো ফোনেরও কাজ আছে।', 'ফোন, টিপস', ''],
            ['মঞ্চে ফিরছে জনপ্রিয় নাটক, টিকিট মিলবে অনলাইনে', 'বিনোদন', 'culture', 'দশ বছর পর নতুন শিল্পীদের নিয়ে আবার মঞ্চে আসছে নাটকটি।', 'নাটক, মঞ্চ', ''],
            ['সপ্তাহের ছুটিতে লোকগানের উৎসব', 'বিনোদন', 'culture', 'তিন দিনের উৎসবে গাইবেন বিভিন্ন জেলার শিল্পীরা।', 'গান, উৎসব', 'feature'],
            ['বিশ্ববিদ্যালয়ে গবেষণার জন্য নতুন বৃত্তি', 'শিক্ষা', 'education', 'স্নাতকোত্তর শিক্ষার্থীরা আবেদন করতে পারবেন মাসের শেষ দিন পর্যন্ত।', 'বৃত্তি, গবেষণা', ''],
            ['পরীক্ষার আগে মন শান্ত রাখার সহজ কিছু অভ্যাস', 'শিক্ষা', 'education', 'ঘুম, বিরতি আর ছোট ছোট লক্ষ্য। শিক্ষকেরা যা বলছেন।', 'পরীক্ষা, টিপস', ''],
            ['শীতের সকালে ঝটপট তিন রকম পিঠা', 'জীবনযাপন', 'life', 'ঘরে থাকা উপকরণেই হবে। সময় লাগবে আধা ঘণ্টা।', 'পিঠা, রান্না', ''],
            ['ছোট বারান্দায় সবজির বাগান করবেন যেভাবে', 'জীবনযাপন', 'life', 'রোদ, মাটি আর পানির হিসাব ঠিক থাকলে টবেই মিলবে টমেটো আর মরিচ।', 'বাগান, সবজি', ''],
        ] as $i => [$title, $category, $picture, $summary, $tags, $kind]) {
            self::$model::create(['title' => $title, 'news_category_id' => $categories[$category] ?? null, 'reporter_id' => count($reporters) ? $reporters[$i % count($reporters)] : null,
                'news_status' => 'published', 'published_at' => $time->copy()->subMinutes(25 + $i * 95)->toDateTimeString(), 'cover_image' => "saas/news/$picture.svg", 'image_caption' => 'ডেমোর জন্য আঁকা ছবি',
                'short_description' => $summary, 'tags' => $tags, 'is_lead' => $kind === 'lead' ? 'yes' : 'no', 'is_breaking' => $kind === 'breaking' ? 'yes' : 'no', 'is_featured' => $kind === 'feature' ? 'yes' : 'no',
                'allow_comments' => 'yes', 'views' => (count($categories) * 97 - $i * 31) % 900 + 40,
                'description' => "<p>$summary</p><p>এটি ডেমো ওয়েবসাইটের জন্য লেখা একটি নমুনা খবর। এখানকার নাম, স্থান আর ঘটনা বানানো।</p><h3>যা জানা দরকার</h3><p>আপনার নিজের পোর্টালে এখানে পুরো খবর থাকবে: ছবি, উদ্ধৃতি, তালিকা আর ভিডিওসহ।</p><blockquote>পাঠক যেন প্রথম দুই লাইনেই মূল কথাটা পেয়ে যান।</blockquote><p>অ্যাডমিন প্যানেল থেকে খবর লেখা, রিভিউ করা আর নির্দিষ্ট সময়ে প্রকাশ করা যায়।</p>"]);
        }
        self::$model::create(['title' => 'রিভিউয়ের জন্য পাঠানো একটি নমুনা খবর', 'news_category_id' => $categories['জাতীয়'] ?? null, 'news_status' => 'review', 'short_description' => 'প্রকাশের আগে সম্পাদক এখানে দেখে নেবেন।', 'description' => '<p>নমুনা লেখা।</p>']);
    }
}
