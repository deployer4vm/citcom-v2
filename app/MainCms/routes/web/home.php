<?php

use App\MainCms\Controllers\HomeController;
use App\MainCms\Controllers\SuggestController;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {
    //--- home
    Route::get('/', [HomeController::class, 'index'])
        ->name('home');
    //--- search
    Route::get('/search', [HomeController::class, 'search'])
        ->name('search');
    //--- rss feed
    Route::get('/rss-feed', [HomeController::class, 'rssFeed'])
        ->name('rss.feed');
});

//--- sitemap XML
Route::get('/sitemap.xml', [HomeController::class, 'sitemapXml'])
    ->name('sitemap.xml');

//--- maintenance
Route::get('/maintenance', [HomeController::class, 'maintenance'])
    ->name('maintenance');

//--- regional
Route::get('/province', [HomeController::class, 'getProvince']);
Route::get('/cities', [HomeController::class, 'getCities']);
Route::get('/city/{provinceId}', [HomeController::class, 'getCity']);

//suggest
Route::prefix('/suggest')->name('suggest.')->group(function () {
    Route::get('/', [SuggestController::class, 'list'])
        ->name('list');
    Route::get('/create', [SuggestController::class, 'create'])
        ->name('create');
    Route::post('/store', [SuggestController::class, 'store'])
        ->name('store');
    Route::get('/{id}/edit', [SuggestController::class, 'edit'])
        ->name('edit');
    Route::put('/{id}', [SuggestController::class, 'update'])
        ->name('update');
    Route::delete('/{id}/force', [SuggestController::class, 'forceDelete'])
        ->name('delete.force');
});

