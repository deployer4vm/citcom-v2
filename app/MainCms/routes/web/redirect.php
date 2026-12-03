<?php

use Illuminate\Support\Facades\Route;

Route::get('admin', function() {
    return redirect()->route('dashboard');
});

Route::get('/'.config('app.fallback_locale'), function () {
    return redirect()->route('home');
});