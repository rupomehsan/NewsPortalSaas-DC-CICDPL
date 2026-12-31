# নিউজ পোর্টাল SaaS: আগে এটা পড়ুন

এই প্রজেক্ট ecommerce SaaS থেকে কপি করে বানানো (Laravel 10, Vue 3)। কাঠামো একই, কাজ আলাদা: প্রতিটি customer নিজের নিউজ পোর্টাল নিজে চালান।

> `docs/`-এর বাকি ফাইলগুলো পুরোনো ecommerce প্রজেক্টের। সেখানকার server, domain আর port **এই প্রজেক্টের নয়**। ওই deploy কমান্ড এখানে চালাবেন না।

## প্রথমবার চালানো
`application/.env.example` থেকে `application/.env`, আর root-এ `.env.docker` (`MYSQL_ROOT_PASSWORD`, `MYSQL_DATABASE`, `MYSQL_USER`, `MYSQL_PASSWORD`) বানান। তারপর:

```
./dev build
./dev artisan key:generate
./dev migrate
./dev artisan db:seed
./dev artisan passport:install
```

পরে শুধু `./dev up` আর `./dev down`। Vue, CSS বা `public/` বদলালে `./dev build`। PHP বদলালে কিছু লাগে না।

## ঠিকানা (শুধু local)
- http://localhost:8086 (platform, `/login`-এ platform admin)
- http://demo-basic.localhost:8086, http://demo-medium.localhost:8086, http://demo-pro.localhost:8086 (`/login`-এ admin)

Demo login `UserManagement/User` আর `SaaSManagement/PlatformAdmin`-এর Seeder-এ। Live করার আগে সব password বদলাতে হবে।

## কোথায় কী
| জিনিস | জায়গা |
|---|---|
| News, NewsCategory, Reporter, NewsComment, Advertisement, Epaper, ReaderMessage | `application/Modules/Management/NewsManagement/` |
| Admin পেজ | `application/resources/js/backend/Views/Management/NewsManagement/` |
| ওয়েবসাইটের পেজ | `application/resources/js/frontend/Pages/Themes/News/` |
| ওয়েবসাইটের controller | `application/Modules/Controllers/Frontend/NewsController.php` |
| প্রকাশের নিয়ম | `application/app/Support/News.php` |
| কোন package-এ কী | `application/config/packages.php` |
| Platform-এর লেখা | `application/config/site_content.php`, পরে Admin → Website |

## Package
- **Basic:** খবর, ক্যাটাগরি, ব্রেকিং, পাঠকের মেসেজ
- **Medium:** + রিপোর্টার, মন্তব্য, বিজ্ঞাপন, নিজের পেজ
- **Pro:** + ই-পেপার, ভিডিও গ্যালারি, একাধিক অফিস

পুরোনো দোকানের module মোছা হয়নি, `config/packages.php`-এর `$commerce` তালিকা দিয়ে বন্ধ।

## নিয়ম
- `news-publish` অনুমতি না থাকলে খবর Draft বা Review-এ থাকে, আর প্রকাশিত খবর বদলানো যায় না।
- "Publish at"-এ পরের সময় দিলে খবর তখন নিজে থেকেই আসে (বাংলাদেশ সময়)।
- মন্তব্য অনুমোদনের পর দেখা যায়।
- Google Search Console-এ `/sitemap.xml` দিন। RSS: `/feed`।

## Test
`tests/Feature/Saas/NewsTest.php` নতুন অংশের। দোকানের পুরোনো test `TenancyTestCase::CLOSED_SHOP_TESTS`-এ skip করা। Test আলাদা `newsportal_test` database-এ চলে।
