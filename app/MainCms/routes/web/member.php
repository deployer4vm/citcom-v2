<?php

use App\MainCms\Controllers\Member\CompanyIndustryController;
use App\MainCms\Controllers\MemberController as memberFEController;
use App\MainCms\Controllers\Member\CompanyCategoryController;
use App\MainCms\Controllers\Member\CompanyStackController;
use App\MainCms\Controllers\Member\MemberController;
use App\MainCms\Controllers\Member\MemberMediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/member')->middleware(['auth', 'permission:member'])->name('member.')->group(function () {

    // autocomplete
    Route::get('autocomplete', [MemberController::class, 'listAutoComplete']);

    // member
    Route::get('/', [MemberController::class, 'list'])
        ->name('list');

    //export
    Route::post('/export', [MemberController::class, 'export'])
    ->name('export');

    Route::get('/create', [MemberController::class, 'create'])
        ->name('create')
        ->middleware('permission:member_create');
    Route::post('/store', [MemberController::class, 'store'])
        ->name('store')
        ->middleware('permission:member_create');
    Route::put('/reset-position', [MemberController::class, 'resetPosition'])
        ->name('resetPosition')
        ->middleware('permission:member_update');
    Route::post('/position-drag', [MemberController::class, 'positionDrag'])
        ->name('positionDrag')
        ->middleware('permission:member_update');
    Route::get('/{id}/download', [MemberController::class, 'download'])
        ->name('download');
    Route::get('/{id}/edit', [MemberController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:member_update');
    Route::put('/{id}', [MemberController::class, 'update'])
        ->name('update')
        ->middleware('permission:member_update');
    Route::put('/{id}/selected', [MemberController::class, 'selected'])
        ->name('selected')
        ->middleware('permission:member_selected');
    Route::put('/{id}/approval/{approval}', [MemberController::class, 'approval'])
        ->name('approval')
        ->middleware('permission:member_update');
    Route::put('/{id}/position/{position}', [MemberController::class, 'position'])
        ->name('position')
        ->middleware('permission:member_update');
    Route::delete('/{id}/force', [MemberController::class, 'forceDelete'])
        ->name('delete.force')
        ->middleware('permission:member_delete');

    // company category
    Route::prefix('/company_category')->middleware('permission:company_category')->name('company_category.')->group(function () {
        Route::get('/', [CompanyCategoryController::class, 'list'])
            ->name('list');

        Route::get('/create', [CompanyCategoryController::class, 'create'])
            ->name('create')
            ->middleware('permission:company_category_create');
        Route::post('/store', [CompanyCategoryController::class, 'store'])
            ->name('store')
            ->middleware('permission:company_category_create');
        Route::get('/{id}/edit', [CompanyCategoryController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:company_category_update');
        Route::put('/{id}', [CompanyCategoryController::class, 'update'])
            ->name('update')
            ->middleware('permission:company_category_update');
        Route::delete('/{id}/force', [CompanyCategoryController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:company_category_delete');
    });

    // company industry
    Route::prefix('/company_industry')->middleware('permission:company_industry')->name('company_industry.')->group(function () {
        Route::get('/', [CompanyIndustryController::class, 'list'])
            ->name('list');

        Route::get('/create', [CompanyIndustryController::class, 'create'])
            ->name('create')
            ->middleware('permission:company_industry_create');
        Route::post('/store', [CompanyIndustryController::class, 'store'])
            ->name('store')
            ->middleware('permission:company_industry_create');
        Route::get('/{id}/edit', [CompanyIndustryController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:company_industry_update');
        Route::put('/{id}', [CompanyIndustryController::class, 'update'])
            ->name('update')
            ->middleware('permission:company_industry_update');
        Route::delete('/{id}/force', [CompanyIndustryController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:company_industry_delete');
    });

    // company stack
    Route::prefix('/company_stack')->middleware('permission:company_stack')->name('company_stack.')->group(function () {
        Route::get('/', [CompanyStackController::class, 'list'])
            ->name('list');

        Route::get('/create', [CompanyStackController::class, 'create'])
            ->name('create')
            ->middleware('permission:company_stack_create');
        Route::post('/store', [CompanyStackController::class, 'store'])
            ->name('store')
            ->middleware('permission:company_stack_create');
        Route::get('/{id}/edit', [CompanyStackController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:company_stack_update');
        Route::put('/{id}', [CompanyStackController::class, 'update'])
            ->name('update')
            ->middleware('permission:company_stack_update');
        Route::delete('/{id}/force', [CompanyStackController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:company_stack_delete');
    });

    // media
    Route::prefix('{memberId}/media')->middleware('permission:member_media')->name('media.')->group(function () {

        Route::get('/category', [MemberMediaController::class, 'listCategory'])
            ->name('listCategory');

        Route::get('/', [MemberMediaController::class, 'list'])
            ->name('list');

        Route::get('/create', [MemberMediaController::class, 'create'])
            ->name('create')
            ->middleware('permission:member_media_create');
        Route::post('/store', [MemberMediaController::class, 'store'])
            ->name('store')
            ->middleware('permission:member_media_create');
        Route::put('/reset-position', [MemberMediaController::class, 'resetPosition'])
            ->name('resetPosition')
            ->middleware('permission:member_media_update');
        Route::post('/position-drag', [MemberMediaController::class, 'positionDrag'])
            ->name('positionDrag')
            ->middleware('permission:member_media_update');
        Route::get('/{id}/edit', [MemberMediaController::class, 'edit'])
            ->name('edit')
            ->middleware('permission:member_media_update');
        Route::put('/{id}', [MemberMediaController::class, 'update'])
            ->name('update')
            ->middleware('permission:member_media_update');
        Route::put('/{id}/publish', [MemberMediaController::class, 'publish'])
            ->name('publish')
            ->middleware('permission:member_media_update');
        Route::put('/{id}/position/{position}', [MemberMediaController::class, 'position'])
            ->name('position')
            ->middleware('permission:member_media_update');
        Route::delete('/{id}/force', [MemberMediaController::class, 'forceDelete'])
            ->name('delete.force')
            ->middleware('permission:member_media_delete');
    });
});

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {
    Route::get('member', [memberFEController::class, 'list'])->name('member.fe.readList');

    //read one
    Route::get('member/{slugPost}', [memberFEController::class, 'read'])
        ->name('member.fe.read');
});

Route::get('/member/{memberId}/media/{id}/download', [MemberMediaController::class, 'download'])
    ->name('member.media.download');
Route::match(['post', 'get'], '/formDownload', [memberFEController::class, 'formDownload'])->name('compro.download');
