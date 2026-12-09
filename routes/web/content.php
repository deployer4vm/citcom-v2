<?php

use App\Http\Controllers\Content\ContentCategoryController;
use App\Http\Controllers\Content\ContentPostController;
use App\Http\Controllers\Content\ContentPostMediaController;
use App\Http\Controllers\Content\ContentSectionController;
use App\Http\Middleware\ManageContentPost;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/content')->middleware(['auth', 'permission:content'])->name('content.')->group(function () {

    // autocomplete
    Route::get('section/autocomplete', [ContentSectionController::class, 'listAutoComplete']);
    Route::get('category/autocomplete', [ContentCategoryController::class, 'listAutoComplete']);
    Route::get('post/autocomplete', [ContentPostController::class, 'listAutoComplete']);

    //--- section
    Route::prefix('section')->middleware('permission:content_section')->name('section.')->group(function () {
        Route::get('/', [ContentSectionController::class, 'list'])
            ->name('list');

        Route::get('/create', [ContentSectionController::class, 'create'])
            ->name('create')
            ->middleware('permission:content_section_create');
        Route::post('/store', [ContentSectionController::class, 'store'])
            ->name('store')
            ->middleware('permission:content_section_create');
        Route::put('/reset-position', [ContentSectionController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:content_section_update');
        Route::post('/position-drag', [ContentSectionController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:content_section_update');
        Route::get('/{id}/edit', [ContentSectionController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:content_section_update');
        Route::put('/{id}', [ContentSectionController::class, 'update'])
            ->name('update')
            ->middleware('permission:content_section_update');
        Route::put('/{id}/publish', [ContentSectionController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:content_section_update');
        Route::put('/{id}/approval/{approval}', [ContentSectionController::class, 'approval'])
            ->name('approval')
            ->middleware('permission:content_section_update');
        Route::put('/{id}/position/{position}', [ContentSectionController::class, 'position'])
            ->name('position')
            ->middleware('permission:content_section_update');
        Route::delete('/{id}/force', [ContentSectionController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:content_section_delete');

        //--- category
        Route::prefix('{sectionId}/category')->middleware('permission:content_category')->name('category.')->group(function () {
            Route::get('/', [ContentCategoryController::class, 'list'])
                ->name('list');

            Route::get('/create', [ContentCategoryController::class, 'create'])
                ->name('create')
                ->middleware('permission:content_category_create');
            Route::post('/store', [ContentCategoryController::class, 'store'])
                ->name('store')
                ->middleware('permission:content_category_create');
            Route::put('/reset-position', [ContentCategoryController::class, 'resetPosition'])
                ->name('resetPosition')
                ->middleware('permission:content_category_update');
            Route::post('/position-drag', [ContentCategoryController::class, 'positionDrag'])
                ->name('positionDrag')
                ->middleware('permission:content_category_update');
            Route::get('/{id}/edit', [ContentCategoryController::class, 'edit'])
                ->name('edit')
                ->middleware('permission:content_category_update');
            Route::put('/{id}', [ContentCategoryController::class, 'update'])
                ->name('update')
                ->middleware('permission:content_category_update');
            Route::put('/{id}/publish', [ContentCategoryController::class, 'publish'])
                ->name('publish')
                ->middleware('permission:content_category_update');
            Route::put('/{id}/approval/{approval}', [ContentCategoryController::class, 'approval'])
                ->name('approval')
                ->middleware('permission:content_category_update');
            Route::put('/{id}/position/{position}', [ContentCategoryController::class, 'position'])
                ->name('position')
                ->middleware('permission:content_category_update');
            Route::delete('/{id}/force', [ContentCategoryController::class, 'forceDelete'])
                ->name('delete.force')
                ->middleware('permission:content_category_delete');
        });

        //--- post
        Route::prefix('{sectionId}/post')->middleware('permission:content_post')->name('post.')->group(function () {
            Route::withoutMiddleware(['permission:content', 'permission:content_section', 'permission:content_post'])
                ->group(function () {
                    Route::get('/', [ContentPostController::class, 'list'])
                        ->name('list')->middleware(ManageContentPost::class);
                    Route::middleware(ManageContentPost::class.':content_post_create')->group(function () {
                        Route::get('/create', [ContentPostController::class, 'create'])->name('create');
                        Route::post('/store', [ContentPostController::class, 'store'])->name('store');
                    });
                    Route::middleware(ManageContentPost::class.':content_post_update')->group(function () {
                        Route::get('/{id}/edit', [ContentPostController::class, 'edit'])->whereNumber('id')->name('edit');
                        Route::put('/{id}', [ContentPostController::class, 'update'])->whereNumber('id')->name('update');
                    });
                });
            Route::put('/reset-position', [ContentPostController::class, 'resetPosition'])
                ->name('resetPosition')
                ->middleware('permission:content_post_update');
            Route::post('/position-drag', [ContentPostController::class, 'positionDrag'])
                ->name('positionDrag')
                ->middleware('permission:content_post_update');
            Route::put('/{id}/publish', [ContentPostController::class, 'publish'])
                ->name('publish')
                ->middleware('permission:content_post_update');
            Route::put('/{id}/selected', [ContentPostController::class, 'selected'])
                ->name('selected')
                ->middleware('permission:content_post_selected');
            Route::put('/{id}/approval/{approval}', [ContentPostController::class, 'approval'])
                ->name('approval')
                ->middleware('permission:content_post_update');
            Route::put('/{id}/position/{position}', [ContentPostController::class, 'position'])
                ->name('position')
                ->middleware('permission:content_post_update');
            Route::delete('/{id}/force', [ContentPostController::class, 'forceDelete'])
                ->name('delete.force')
                ->middleware('permission:content_post_delete');

            // media
            Route::prefix('{postId}/media')->middleware('permission:content_post_media')->name('media.')->group(function () {
                Route::get('/', [ContentPostMediaController::class, 'list'])
                    ->name('list');

                Route::get('/create', [ContentPostMediaController::class, 'create'])
                    ->name('create')
                    ->middleware('permission:content_post_media_create');
                Route::post('/store', [ContentPostMediaController::class, 'store'])
                    ->name('store')
                    ->middleware('permission:content_post_media_create');
                Route::put('/reset-position', [ContentPostMediaController::class, 'resetPosition'])
                    ->name('resetPosition')
                    ->middleware('permission:content_post_media_update');
                Route::post('/position-drag', [ContentPostMediaController::class, 'positionDrag'])
                    ->name('positionDrag')
                    ->middleware('permission:content_post_media_update');
                Route::get('/{id}/edit', [ContentPostMediaController::class, 'edit'])
                    ->name('edit')
                    ->middleware('permission:content_post_media_update');
                Route::put('/{id}', [ContentPostMediaController::class, 'update'])
                    ->name('update')
                    ->middleware('permission:content_post_media_update');
                Route::put('/{id}/publish', [ContentPostMediaController::class, 'publish'])
                    ->name('publish')
                    ->middleware('permission:content_post_media_update');
                Route::put('/{id}/position/{position}', [ContentPostMediaController::class, 'position'])
                    ->name('position')
                    ->middleware('permission:content_post_media_update');
                Route::delete('/{id}/force', [ContentPostMediaController::class, 'forceDelete'])
                    ->name('delete.force')
                    ->middleware('permission:content_post_media_delete');
            });
        });
    });

});
