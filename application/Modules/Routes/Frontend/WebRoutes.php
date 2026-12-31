<?php

use Illuminate\Support\Facades\Route;
use Modules\Controllers\Frontend\Auth\AuthController;
use Modules\Controllers\Frontend\FrontendController;
use Modules\Controllers\Frontend\NewsController;
use Modules\Management\SaaSManagement\Signup\Controller\Controller as SignupController;
use Modules\Management\SaaSManagement\Tenant\Controller\MagicLoginController;
use Modules\Management\SaaSManagement\Tenant\Controller\TlsCheckController;
use Modules\Management\SaaSManagement\Subscription\Controller\PaymentController;

/*
|--------------------------------------------------------------------------
| SaaS: signup (central domain) and one-time login links (shop domain)
|--------------------------------------------------------------------------
*/
Route::get('/signup', [SignupController::class, 'page'])->middleware(['central', 'locale:url'])->name('saas.signup');
foreach (['terms', 'privacy', 'refund', 'help'] as $page) {
    Route::get('/' . $page, [FrontendController::class, 'legalPage'])->defaults('page', $page)->middleware(['central', 'locale:url'])->name('saas.' . $page);
}
Route::get('/packages/{slug}', [FrontendController::class, 'packagePage'])->where('slug', '[A-Za-z0-9_-]+')->middleware(['central', 'locale:url'])->name('saas.package');
Route::get('/saas/magic-login/{user}', MagicLoginController::class)
    ->whereNumber('user')
    ->middleware(['signed:relative', 'throttle:saas-magic-login'])
    ->name('saas.magic-login');

// Merchant's browser returns from the payment gateway (gateway POSTs a form: CSRF exempt)
Route::match(['get', 'post'], '/saas/payment-return/{gateway}/{result}', [PaymentController::class, 'browserReturn'])
    ->whereAlpha('gateway')->whereIn('result', PaymentController::RESULTS)
    ->name('saas.payment-return');

// Uptime monitor
Route::get('/health', \Modules\Management\SaaSManagement\PlatformAdmin\Controller\HealthController::class)->name('saas.health');

// Caddy on-demand TLS "ask" endpoint (answers local requests only)
Route::get('/internal/tls-check', TlsCheckController::class)->name('saas.tls-check');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/',[FrontendController::class,"HomePage"])->name('home');

/*
|--------------------------------------------------------------------------
| A customer's news website (Pages/Themes/News)
|--------------------------------------------------------------------------
*/
Route::controller(NewsController::class)->middleware('storefront:news')->group(function () {
    Route::get('/latest', 'latest')->name('news.latest');            // also the archive: ?date=2026-12-31
    Route::get('/search', 'search')->name('news.search');
    Route::get('/category/{slug}', 'category')->name('news.category');
    Route::get('/tag/{tag}', 'tag')->name('news.tag');
    Route::get('/news/{slug}', 'article')->name('news.article');
    Route::post('/news/{slug}/view', 'countView')->middleware('throttle:60,1')->name('news.view');
    Route::post('/news/{slug}/comment', 'sendComment')->middleware(['locale', 'throttle:5,1'])->name('news.comment');
    Route::get('/reporters', 'reporters')->name('news.reporters');
    Route::get('/reporter/{slug}', 'reporter')->name('news.reporter');
    Route::get('/epaper', 'epaper')->name('news.epaper');
    Route::get('/epaper/{slug}', 'epaper')->name('news.epaper.edition');
    Route::get('/ad/{slug}', 'advertisement')->middleware('throttle:60,1')->name('news.ad');
    Route::get('/feed', 'feed')->name('news.feed');
    Route::get('/sitemap.xml', 'sitemap')->name('news.sitemap');
    Route::get('/page/{name}', 'infoPage')->whereIn('name', NewsController::INFO_PAGES)->name('shop.info');
    Route::get('/page/{slug}', 'customPage')->name('shop.page');    // Website Management -> Custom Page
    Route::get('/contact', 'contact')->name('shop.contact');
    Route::post('/message', 'sendReaderMessage')->middleware(['locale', 'throttle:5,1'])->name('news.message');
});

Route::get('/login', [AuthController::class, 'LoginPage'])->name('LoginPage');
Route::get('/forgot-password', [AuthController::class, 'ForgotPassword'])->name('ForgotPassword');
