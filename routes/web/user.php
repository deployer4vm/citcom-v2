<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\User\RoleController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserLogController;
use App\Http\Controllers\User\UserLoginFailedController;
use Illuminate\Support\Facades\Route;

$group = ['middleware' => ['language']];

if (config('cmConfig.system.language.needLocale')) {
    $group['prefix'] = '{locale?}';
}

// AUTHENTICATION
Route::middleware('guest')->group(function () {
    //--- login
    Route::get('admin/authentication', [LoginController::class, 'showLoginForm'])
        ->name('login');
    Route::post('admin/authentication', [LoginController::class, 'login']);
    // jika login frontend tidak aktif maka redirect ke 404
    if (!config('cmsConfig.module.user.auth.login')) {
        Route::get('login', function() {
            return abort(404);
        })->name('login.fe');
    } else {
        Route::get('login', [LoginController::class, 'showLoginForm'])
            ->name('login.fe');
        Route::post('login', [LoginController::class, 'login']);
    }

     //--- forgot password
     Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.email');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);

    //--- reset password
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('reset-password/send', [ResetPasswordController::class, 'reset'])
        ->name('password.update');

    //--- register
    Route::get('register', [RegisterController::class, 'showRegisterForm'])
        ->name('register');
    Route::post('register', [RegisterController::class, 'register'])
        ->name('register');
    //--- activate account
    Route::get('register/activate', [RegisterController::class, 'showActivateForm'])
        ->name('register.activate.form');
    Route::post('register/activate/send', [RegisterController::class, 'sendLinkActivate'])
        ->name('register.activate.send');
    Route::get('register/activate/{email}/{expired}', [RegisterController::class, 'activate'])
        ->name('register.activate');
});

//--- logout
Route::middleware('auth')->post('logout', [LoginController::class, 'logout'])
    ->name('logout');

// MANAGE USER
Route::prefix('admin/user')->middleware('auth')->name('user.')->group(function () {
    // group role webdev|super
    Route::middleware('role:webdev|super')->group(function () {
        //--- role
        Route::prefix('role')->name('role.')->group(function () {
            Route::get('/', [RoleController::class, 'list'])
                ->name('list');
            Route::get('create', [RoleController::class, 'create'])
                ->name('create');
            Route::post('/', [RoleController::class, 'store'])
                ->name('store');
            Route::get('{id}/edit', [RoleController::class, 'edit'])
                ->name('edit');
            Route::put('{id}', [RoleController::class, 'update'])
                ->name('update');
            Route::delete('/{id}', [RoleController::class, 'delete'])
                ->name('delete');
        });
    });

    //--- profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile']);

    //--- change avatar
    Route::put('/profile/avatar/change', [UserController::class, 'changeAvatar'])
        ->name('profile.avatar.change');
    Route::put('/profile/avatar/remove', [UserController::class, 'removeAvatar'])
        ->name('profile.avatar.remove');

    //--- verification email
    Route::get('profile/email/send', [UserController::class, 'sendMailVerification'])
        ->name('profile.email.send');
    Route::get('profile/email/verification/{email}/{expired}', [UserController::class, 'verified'])
        ->name('profile.email.verification');

    //--- user
    Route::get('/', [UserController::class, 'list'])
        ->name('list')
        ->middleware('permission:users');
    Route::get('trash', [UserController::class, 'trash'])
        ->name('trash')
        ->middleware('role:webdev|super');

    //--- log
    Route::get('log', [UserLogController::class, 'list'])
        ->name('log.list')
        ->middleware('permission:users');
    Route::delete('log/reset', [UserLogController::class, 'reset'])
        ->name('log.reset')
        ->middleware('role:webdev|super');
    Route::delete('log/{id}', [UserLogController::class, 'delete'])
        ->name('log.destroy')
        ->middleware('role:webdev|super');

    //--- login failed
    Route::get('login-failed', [UserLoginFailedController::class, 'list'])
        ->name('loginFailed.list')
        ->middleware('role:webdev|super');
    Route::delete('login-failed/reset', [UserLoginFailedController::class, 'reset'])
        ->name('loginFailed.reset')
        ->middleware('role:webdev|super');
    Route::delete('login-failed/{ip}', [UserLoginFailedController::class, 'delete'])
        ->name('loginFailed.destroy')
        ->middleware('role:webdev|super');

     // proccess
     Route::get('create', [UserController::class, 'create'])
        ->name('create')
        ->middleware('permission:user_create');
    Route::post('/', [UserController::class, 'store'])
        ->name('store')
        ->middleware('permission:user_create');
    Route::put('{id}/bypass', [UserController::class, 'bypass'])
        ->name('bypass')
        ->middleware(['role:webdev|super|admin', 'permission:users']);
    Route::post('impersonation/stop', [UserController::class, 'stopBypass'])
        ->name('bypass.stop');
    Route::get('{id}/edit', [UserController::class, 'edit'])
        ->name('edit')
        ->middleware('permission:user_update');
    Route::get('{id}/detail', [UserController::class, 'detail'])
        ->name('detail')
        ->middleware('permission:users');
    Route::put('{id}', [UserController::class, 'update'])
        ->name('update')
        ->middleware('permission:user_update');
    Route::put('{id}/activate', [UserController::class, 'activate'])
        ->name('activate')
        ->middleware('permission:user_update');

    Route::delete('{id}', [UserController::class, 'delete'])
        ->name('delete')
        ->middleware('permission:user_delete');
    Route::delete('{id}/force', [UserController::class, 'forceDelete'])
        ->name('delete.force');
    Route::put('{id}/restore', [UserController::class, 'restore'])
        ->name('restore')
        ->middleware('role:webdev|super');
});
