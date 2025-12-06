<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\GeneralSettingsController;

// Admin Controll

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;

// Home page
Route::get('/', [HomeController::class, 'index']);

// Posts
Route::prefix('posts')->name('posts.')->group(function () {
    // Show Posts
    Route::get('/', [PostController::class, 'index'])->name('index');

    // Show post 
    Route::get('/{slug}', [PostController::class, 'show'])->name('show');

    // Search posts
    Route::get('/search/query', [PostController::class, 'search'])->name('search');
});

// Categories
Route::prefix('categories')->name('categories.')->group(function () {
    // Show categories
    Route::get('/', [CategoryController::class, 'index'])->name('index');

    // Show category posts
    Route::get('/slug', [CategoryController::class, 'search'])->name('show');

});

Route::prefix('pages')->name('pages.')->group(function () {

    Route::get('/about', [PageController::class, 'about'])->name('about');

    Route::get('/contact', [PageController::class, 'contact'])->name('contact');

    Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
});


// Admin Route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['redirect.auth'])->group(function () {
        Route::controller(AuthController::class)->group(function () {
            Route::get('/login', 'showLoginForm')->name('login');
            Route::post('/login', 'loginHandler')->name('login.submit');

            Route::get('/password/reset/{token}', 'showResetPasswordForm')->name('reset_password_form');
            Route::post('/password-reset', 'resetPasswordHandler')->name('reset_password_form.submit');

            Route::get('/forgot', 'showForgotForm')->name('forgot');
            Route::post('/forgot', 'forgotHandler')->name('forgot.submit');

            Route::get('/register', 'showRegisterForm')->name('register');
            Route::post('/register', 'register')->name('register.submit');


            Route::post('/logout', 'logout')->name('logout');
        });

        Route::middleware(['admin'])->group(function () {
            Route::controller(AdminController::class)->group(function () {
                
                Route::get('/', 'index')->name('dashboard');
                Route::get('/dashboard', 'index')->name('dashboard');
    
                Route::get('/profile', 'profileView')->name('profile_view');
                Route::post('/password-update', 'updatePasswordUser')->name('update_password_form.submit');
                Route::post('/personal-details', 'personalDetails')->name('personal_details.submit');
                Route::post('/social-links-user', 'socialLinksUser')->name('social_links_user.submit');
            });

            Route::controller(GeneralSettingsController::class)->group(function () {
                Route::middleware(['super.admin'])->group(function () {
                    Route::get('/settings-site', 'settingsSite')->name('settings_site');
                    Route::post('/settings-site', 'settingsSiteHandller')->name('settings_site.submit');
                    Route::post('/upload-image', 'uploadImageHandller')->name('upload_image_logo_favicon.submit');
                    Route::delete('/delete-image', 'deleteImageHandller')->name('delete_image_logo_favicon.submit');
                });
            });
        });
    });
});
