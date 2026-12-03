<?php

use App\MainCms\Controllers\PageController;
use App\Models\Master\Url;
use App\Models\Page\Page;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {

    Route::get('page', [PageController::class, 'list'])->name('page.readList');

    if (!App::runningInConsole()) {
        $indexUrl = Url::where('module', 'page')->get();
        if ($indexUrl->count() > 0) {
            foreach ($indexUrl as $key => $value) {
                Route::get($value['slug'], [PageController::class, 'read'])
                    ->name('page.read.'.$value['slug']);
            }

            $childs = Page::where('parent', '!=', 0)->whereNotNull('parent')->get();
            foreach ($childs as $key => $value) {
                Route::get($value['slug_child'], [PageController::class, 'read'])
                    ->name('page.read.child.'.$value['slug']);
            }
        }
    }

});