<?php

// Every POST route is protected against forged requests by the "web" middleware.

use App\Http\Controllers\Admin;
use App\Http\Controllers\Install;
use App\Http\Controllers\Upgrade;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*--------------------
| Script Installation Routes
+---------------------*/
Route::get('/install', [Install\HomeController::class, 'index'])->middleware('not.installed');
Route::get('/install/success', [Install\SuccessController::class, 'index']);
Route::prefix('install')->middleware('not.installed')->group(function () {
    Route::get('/check-permission', [Install\PermissionController::class, 'index']);
    Route::get('/database-info', [Install\DatabaseController::class, 'index']);
    Route::post('/database-info', [Install\DatabaseController::class, 'post']);
    Route::get('/import', [Install\ImportController::class, 'index']);
    Route::post('/import', [Install\ImportController::class, 'post']);
});

Route::get('/upgrade', [Upgrade\IndexController::class, 'index'])->middleware('admin');
Route::post('/upgrade', [Upgrade\IndexController::class, 'upgrade'])->middleware('admin');


Route::get('/', [HomeController::class, 'index']);
Route::get('/signup', [SignupController::class, 'index']);
Route::post('/signup', [SignupController::class, 'post']);
Route::get('/signup/verify/{key}', [SignupController::class, 'verify']);
Route::get('/signup/resend-activation', [SignupController::class, 'resend']);
Route::post('/signup/resend-activation', [SignupController::class, 'resendPost']);
Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'post']);
Route::get('/logout', [LoginController::class, 'logout']);
Route::get('/forgot-password', [LoginController::class, 'recover']);
Route::post('/forgot-password', [LoginController::class, 'recoverPost']);
Route::get('/reset-password/{key}', [LoginController::class, 'reset']);
Route::post('/reset-password/{key}', [LoginController::class, 'resetPost']);
Route::post('/upload', [UploadController::class, 'index']);
Route::post('/upload/link', [UploadController::class, 'link']);
Route::get('/upload/pre-success', [UploadController::class, 'preSuccess']);
Route::get('/upload/success', [UploadController::class, 'success']);
Route::post('/upload/success', [UploadController::class, 'updateEmail'])->middleware('active');
Route::get('/v/{id}', [ImageController::class, 'index']);
Route::get('/view/{uid}', [ImageController::class, 'index']);
Route::get('/user/images', [UserController::class, 'images'])->middleware('active');
Route::post('/image-delete/{id}', [ImageController::class, 'delete'])->middleware('active');
Route::get('/user/change-password', [UserController::class, 'password'])->middleware('active');
Route::post('/user/change-password', [UserController::class, 'passwordPost'])->middleware('active');
Route::get('/gallery', [GalleryController::class, 'index']);
Route::post('/user/set-image-type/{id}', [ImageController::class, 'setType'])->middleware('active');
Route::get('/user/image-settings', [UserController::class, 'imageSettings'])->middleware('active');
Route::post('/user/image-settings', [UserController::class, 'imageSettingsPost'])->middleware('active');
Route::get('/user/account', [UserController::class, 'account'])->middleware('active');
Route::post('/image-report/{imageId}/{reasonId}', [ImageController::class, 'report']);
Route::post('/image-like/{imageId}/{action}', [ImageController::class, 'like']);
Route::get('/p/{name}', [PageController::class, 'index']);
Route::get('/image-nextprev/{id}', [ImageController::class, 'nextPrev']);
Route::get('/crop/{id}', [ImageController::class, 'crop'])->middleware('active');
Route::post('/crop/{id}', [ImageController::class, 'crop'])->middleware('active');
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
Route::get('/sitemap-{number}.xml', [SitemapController::class, 'images'])->where('number', '[0-9]{1,5}');
Route::get('/social/facebook', [SocialController::class, 'facebook']);
Route::get('/social/google', [SocialController::class, 'google']);

/***************
* Admin Routes
***************/
Route::get('/admin', [Admin\AuthController::class, 'index']);
Route::post('/admin', [Admin\AuthController::class, 'loginPost']);
Route::get('/admin/forgot-password', [Admin\AuthController::class, 'forgotPassword']);
Route::post('/admin/forgot-password', [Admin\AuthController::class, 'forgotPasswordPost']);
Route::get('/admin/password-reset/{key}', [Admin\AuthController::class, 'resetPassword']);

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/logout', [Admin\AuthController::class, 'logout']);
    Route::get('/home', [Admin\HomeController::class, 'index']);
    Route::get('/users', [Admin\UserController::class, 'index']);
    Route::get('/user/edit/{id}', [Admin\UserController::class, 'edit']);
    Route::post('/user/edit/{id}', [Admin\UserController::class, 'editPost']);
    Route::post('/user/delete/{id}', [Admin\UserController::class, 'delete']);
    Route::get('/user/images/{id}', [Admin\UserController::class, 'images']);
    Route::get('/images', [Admin\ImageController::class, 'index']);
    Route::post('/image/delete/{id}', [Admin\ImageController::class, 'delete']);
    Route::get('/image/edit/{id}', [Admin\ImageController::class, 'edit']);
    Route::post('/image/edit/{id}', [Admin\ImageController::class, 'editPost']);
    Route::post('/image/approve/{id}', [Admin\ImageController::class, 'approve']);
    Route::get('/image/{id}', [Admin\ImageController::class, 'view']);
    Route::get('/settings', [Admin\SettingsController::class, 'index']);
    Route::post('/settings', [Admin\SettingsController::class, 'settingsPost']);
    Route::get('/mail-settings', [Admin\SettingsController::class, 'mail']);
    Route::post('/mail-settings',[Admin\SettingsController::class, 'mailPost']);
    Route::get('/change-password', [Admin\SettingsController::class, 'changePassword']);
    Route::post('/change-password', [Admin\SettingsController::class, 'changePasswordPost']);
    Route::get('/spam-reports', [Admin\SpamReportsController::class, 'index']);
    Route::get('/search-images', [Admin\SearchController::class, 'index']);
    Route::get('/pages', [Admin\PageController::class, 'index']);
    Route::get('/page/add', [Admin\PageController::class, 'add']);
    Route::post('/page/add', [Admin\PageController::class, 'addPost']);
    Route::get('/page/edit/{id}', [Admin\PageController::class, 'edit']);
    Route::post('/page/edit/{id}', [Admin\PageController::class, 'editPost']);
    Route::post('/page/delete/{id}', [Admin\PageController::class, 'delete']);
    Route::get('/ads', [Admin\AdController::class, 'index']);
    Route::get('/ad/edit/{id}', [Admin\AdController::class, 'edit']);
    Route::post('/ad/edit/{id}', [Admin\AdController::class, 'editPost']);
    Route::get('/servers', [Admin\ServerController::class, 'index']);
    Route::post('/servers', [Admin\ServerController::class, 'add']);
    Route::post('/server/status-change/{id}', [Admin\ServerController::class, 'status']);
    Route::post('/server/edit', [Admin\ServerController::class, 'edit']);
    Route::get('/server/test/{id}', [Admin\ServerController::class, 'test']);
});

// Unknown pages also get the session, so the menu shows who is logged in.
Route::fallback(fn () => abort(404));
