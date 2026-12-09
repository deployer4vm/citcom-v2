<?php

use App\MainCms\Controllers\Content\ElectionController;
use Illuminate\Support\Facades\Route;

Route::get('admin/feature/elections', [ElectionController::class, 'index'])
    ->middleware(['auth', 'permission:elections|feature', 'permission:elections|content', 'permission:elections|content_section'])
    ->name('feature.elections');

Route::middleware('language')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('account/elections', [ElectionController::class, 'memberIndex'])->name('member.elections.index');
        Route::get('account/elections/{section}', [ElectionController::class, 'show'])
            ->whereNumber('section')->name('member.elections.show');
        Route::post('account/elections/{section}/vote', [ElectionController::class, 'store'])
            ->whereNumber('section')->middleware('throttle:10,1')->name('member.elections.vote');
        Route::post('account/dashboard/elections/{section}/vote', [ElectionController::class, 'store'])
            ->whereNumber('section')->middleware('throttle:10,1')->name('member.dashboard.elections.vote');
    });

    Route::get('elections/{section}', [ElectionController::class, 'show'])
        ->whereNumber('section')->name('content.election.show');
    Route::post('elections/{section}/vote', [ElectionController::class, 'store'])
        ->whereNumber('section')->middleware(['auth', 'throttle:10,1'])->name('content.election.vote');
});

Route::get('admin/content/section/{sectionId}/election', [ElectionController::class, 'results'])
    ->whereNumber('sectionId')->middleware(['auth', 'permission:elections|content', 'permission:elections|content_section'])
    ->name('content.section.election.results');
