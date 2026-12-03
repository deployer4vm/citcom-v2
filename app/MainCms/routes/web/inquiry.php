<?php

use App\MainCms\Controllers\InquiryController;
use App\Models\Master\Url;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmsConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

Route::group($group, function () {

    Route::get('inquiry', [InquiryController::class, 'list'])->name('inquiry.readList');

    if (!App::runningInConsole()) {
        $indexUrl = Url::where('module', 'inquiry')->get();
        if ($indexUrl->count() > 0) {
            foreach ($indexUrl as $key => $value) {
                Route::get($value['slug'], [InquiryController::class, 'read'])
                    ->name('inquiry.read.'.$value['slug']);
            }
        }
    }

});

// submit form
Route::post('inquiry/{id}/submit', [InquiryController::class, 'submitForm'])
    ->name('inquiry.submit');