<?php

use App\MainCms\Controllers\Content\ContentCategoryController;
use App\MainCms\Controllers\Content\ContentPostController;
use App\MainCms\Controllers\Content\ContentSectionController;
use App\Models\Master\Url;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {

    Route::get('content/section', [ContentSectionController::class, 'list'])->name('content.section.readList');
    Route::get('content/category', [ContentCategoryController::class, 'list'])->name('content.category.readList');
    Route::get('content/post', [ContentPostController::class, 'list'])->name('content.post.readList');

    if (!App::runningInConsole()) {
        $indexing = Url::where('module', 'content_section')->get();
        if ($indexing->count() > 0) {
            foreach ($indexing as $key => $value) {

                //--- section
                Route::get($value['slug'], [ContentSectionController::class, 'read'])
                    ->name('content.section.read.'.$value['slug']);

                //--- category
                Route::get($value['slug'].'/cat/{slugCategory}', [ContentCategoryController::class, 'read'])
                    ->name('content.category.read.'.$value['slug']);

                //--- post
                Route::get($value['slug'].'/{slugPost}', [ContentPostController::class, 'read'])
                    ->name('content.post.read.'.$value['slug']);
            }
        }
    }

});