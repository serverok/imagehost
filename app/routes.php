<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the Closure to execute when that URI is requested.
|
*/

/*--------------------
| Script Installation Routes
+---------------------*/
Route::get('/install', ['before' => 'notInstalled', 'uses' => 'Install\\HomeController@index']);
Route::get('/install/success', 'Install\\SuccessController@index');
Route::group(array('prefix'=> 'install', 'before' => 'notInstalled'), function() {
    Route::get('/check-permission', 'Install\\PermissionController@index');
    Route::get('/database-info', 'Install\\DatabaseController@index');
    Route::post('/database-info', ['before' => 'csrf', 'uses' => 'Install\\DatabaseController@post']);
    Route::get('/import', 'Install\\ImportController@index');
    Route::post('/import', ['before' => 'csrf', 'uses' => 'Install\\ImportController@post']);
});

Route::get('/upgrade', ['before' => 'adminAuth', 'uses' => 'Upgrade\\IndexController@index']);
Route::post('/upgrade', ['before' => 'adminAuth|csrf', 'uses' => 'Upgrade\\IndexController@upgrade']);

App::before(function($request)
{
    require 'mail_env.php';
});

Route::get('/', 'HomeController@index');
Route::get('/signup', 'SignupController@index');
Route::post('/signup', ['before' => 'csrf', 'uses' => 'SignupController@post']);
Route::get('/signup/verify/{key}', 'SignupController@verify');
Route::get('/signup/resend-activation', 'SignupController@resend');
Route::post('/signup/resend-activation', ['before' => 'csrf', 'uses' => 'SignupController@resendPost']);
Route::get('/login', 'LoginController@index');
Route::post('/login', ['before' => 'csrf', 'uses' => 'LoginController@post']);
Route::get('/logout', 'LoginController@logout');
Route::get('/forgot-password', 'LoginController@recover');
Route::post('/forgot-password', ['before' => 'csrf', 'uses' => 'LoginController@recoverPost']);
Route::get('/reset-password/{key}', 'LoginController@reset');
Route::post('/reset-password/{key}', ['before' => 'csrf', 'uses' => 'LoginController@resetPost']);
Route::post('/upload', ['before' => 'csrf', 'uses' => 'UploadController@index']);
Route::post('/upload/link', ['before' => 'csrf', 'uses' => 'UploadController@link']);
Route::get('/upload/pre-success', 'UploadController@preSuccess');
Route::get('/upload/success', 'UploadController@success');
Route::post('/upload/success', ['before' => 'csrf|auth', 'uses' => 'UploadController@updateEmail']);
Route::get('/v/{id}', 'ImageController@index');
Route::get('/view/{uid}', 'ImageController@index');
Route::get('/user/images', ['before' => 'auth', 'uses' => 'UserController@images']);
Route::post('/image-delete/{id}', ['before' => 'csrf|auth', 'uses' => 'ImageController@delete']);
Route::get('/user/change-password', ['before' => 'auth', 'uses' => 'UserController@password']);
Route::post('/user/change-password', ['before' => 'csrf|auth', 'uses' => 'UserController@passwordPost']);
Route::get('/gallery', 'GalleryController@index');
Route::post('/user/set-image-type/{id}', ['before' => 'csrf|auth', 'uses' => 'ImageController@setType']);
Route::get('/user/image-settings', ['before' => 'auth', 'uses' => 'UserController@imageSettings']);
Route::post('/user/image-settings', ['before' => 'csrf|auth', 'uses' => 'UserController@imageSettingsPost']);
Route::get('/user/account', ['before' => 'auth', 'uses' => 'UserController@account']);
Route::post('/image-report/{imageId}/{reasonId}', ['before' => 'csrf', 'uses' => 'ImageController@report']);
Route::post('/image-like/{imageId}/{action}', ['before' => 'csrf', 'uses' => 'ImageController@like']);
Route::get('/p/{name}', 'PageController@index');
Route::get('/image-nextprev/{id}', 'ImageController@nextPrev');
Route::get('/crop/{id}', ['before' => 'auth', 'uses' => 'ImageController@crop']);
Route::post('/crop/{id}', ['before' => 'csrf|auth', 'uses' => 'ImageController@crop']);
Route::get('/social/facebook', 'SocialController@facebook');
Route::get('/social/google', 'SocialController@google');

/***************
* Admin Routes
***************/
Route::get('/admin', 'Admin\\AuthController@index');
Route::post('/admin', ['before' => 'csrf', 'uses' => 'Admin\\AuthController@loginPost']);
Route::get('/admin/forgot-password', 'Admin\\AuthController@forgotPassword');
Route::post('/admin/forgot-password', ['before' => 'csrf', 'uses' => 'Admin\\AuthController@forgotPasswordPost']);
Route::get('/admin/password-reset/{key}', 'Admin\\AuthController@resetPassword');

Route::group(array('prefix'=> 'admin', 'before' => 'adminAuth'), function() {
    Route::get('/logout', 'Admin\\AuthController@logout');
    Route::get('/home', 'Admin\\HomeController@index');
    Route::get('/users', 'Admin\\UserController@index');
    Route::get('/user/edit/{id}', 'Admin\\UserController@edit');
    Route::post('/user/edit/{id}', ['before' => 'csrf', 'uses' => 'Admin\\UserController@editPost']);
    Route::post('/user/delete/{id}', ['before' => 'csrf', 'uses' => 'Admin\\UserController@delete']);
    Route::get('/user/images/{id}', 'Admin\\UserController@images');
    Route::get('/images', 'Admin\\ImageController@index');
    Route::post('/image/delete/{id}', ['before' => 'csrf', 'uses' => 'Admin\\ImageController@delete']);
    Route::get('/image/edit/{id}', 'Admin\\ImageController@edit');
    Route::post('/image/edit/{id}', ['before' =>'csrf', 'uses' => 'Admin\\ImageController@editPost']);
    Route::post('/image/approve/{id}', ['before' => 'csrf', 'uses' => 'Admin\\ImageController@approve']);
    Route::get('/image/{id}', 'Admin\\ImageController@view');
    Route::get('/settings', 'Admin\\SettingsController@index');
    Route::post('/settings', ['before' => 'csrf', 'uses' => 'Admin\\SettingsController@settingsPost']);
    Route::get('/mail-settings', 'Admin\\SettingsController@mail');
    Route::post('/mail-settings',['before' => 'csrf', 'uses' => 'Admin\\SettingsController@mailPost']);
    Route::get('/change-password', 'Admin\\SettingsController@changePassword');
    Route::post('/change-password', ['before' => 'csrf', 'uses' => 'Admin\\SettingsController@changePasswordPost']);
    Route::get('/spam-reports', 'Admin\\SpamReportsController@index');
    Route::get('/search-images', 'Admin\\SearchController@index');
    Route::get('/pages', 'Admin\\PageController@index');
    Route::get('/page/add', 'Admin\\PageController@add');
    Route::post('/page/add', ['before' => 'csrf', 'uses' => 'Admin\\PageController@addPost']);
    Route::get('/page/edit/{id}', 'Admin\\PageController@edit');
    Route::post('/page/edit/{id}', ['before' => 'csrf', 'uses' => 'Admin\\PageController@editPost']);
    Route::post('/page/delete/{id}', ['before' => 'csrf', 'uses' => 'Admin\\PageController@delete']);
    Route::get('/ads', 'Admin\\AdController@index');
    Route::get('/ad/edit/{id}', 'Admin\\AdController@edit');
    Route::post('/ad/edit/{id}', ['before' => 'csrf', 'uses' => 'Admin\\AdController@editPost']);
    Route::get('/servers', 'Admin\\ServerController@index');
    Route::post('/servers', ['before' => 'csrf', 'uses' => 'Admin\\ServerController@add']);
    Route::post('/server/status-change/{id}', ['before' => 'csrf', 'uses' => 'Admin\\ServerController@status']);
    Route::post('/server/edit', ['before' => 'csrf', 'uses' => 'Admin\\ServerController@edit']);
    Route::get('/server/test/{id}', 'Admin\\ServerController@test');
});

Route::filter('adminAuth', function()
{
    if (! Admin\AuthController::isLoggedIn()) {
        return Redirect::to('admin');
    }

    if (Session::has('ADMIN_MUST_CHANGE_PASSWORD') && ! Request::is('admin/change-password', 'admin/logout')) {
        return Redirect::to('admin/change-password')
            ->with('flash_error', 'You are using the default password. Please change it to continue.');
    }
});

Route::filter('notInstalled', function()
{
    if (Installer::isInstalled()) {
        App::abort(404);
    }
});
