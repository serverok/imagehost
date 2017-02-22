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
Route::get('/install', 'Install\\HomeController@index');
Route::group(array('prefix'=> 'install'), function() {
    Route::get('/check-permission', 'Install\\PermissionController@index');
    Route::get('/database-info', 'Install\\DatabaseController@index');
    Route::post('/database-info', ['before' => 'csrf', 'uses' => 'Install\\DatabaseController@post']);
    Route::get('/import', 'Install\\ImportController@index');
    Route::post('/import', ['before' => 'csrf', 'uses' => 'Install\\ImportController@post']);
    Route::get('/success', 'Install\\SuccessController@index');
});

if (! Schema::hasTable('settings')) return;

Route::get('/upgrade', 'Upgrade\\IndexController@index');
Route::post('/upgrade', ['before' => 'csrf', 'uses' => 'Upgrade\\IndexController@upgrade']);

App::before(function($request)
{
    Config::set('mail.driver', Settings::get('mail_driver', 'mail'));
    Config::set('mail.host', Settings::get('smtp_host'));
    Config::set('mail.port', Settings::get('smtp_port', 587));
    Config::set('mail.username', Settings::get('smtp_username'));
    Config::set('mail.password', Settings::get('smtp_password'));
    Config::set('mail.from.name', Settings::get('site_name'));
    Config::set('mail.from.address', Settings::get('admin_email'));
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
Route::post('/reset-password/{key}', 'LoginController@resetPost');
Route::post('/upload', ['before' => '', 'uses' => 'UploadController@index']);
Route::post('/upload/link', ['before' => 'csrf', 'uses' => 'UploadController@link']);
Route::get('/upload/success', 'UploadController@success');
Route::get('/v/{id}', 'ImageController@index');
Route::get('/view/{uid}', 'ImageController@index');
Route::get('/user/images', ['before' => 'auth', 'uses' => 'UserController@images']);
Route::get('/image-delete/{id}', ['before' => 'auth', 'uses' => 'ImageController@delete']);
Route::get('/user/change-password', ['before' => 'auth', 'uses' => 'UserController@password']);
Route::post('/user/change-password', ['before' => 'csrf|auth', 'uses' => 'UserController@passwordPost']);
Route::get('/gallery', 'GalleryController@index');
Route::get('/user/set-image-type/{id}', ['before' => 'auth', 'uses' => 'ImageController@setType']);
Route::get('/user/image-settings', ['before' => 'auth', 'uses' => 'UserController@imageSettings']);
Route::post('/user/image-settings', ['before' => 'csrf|auth', 'uses' => 'UserController@imageSettingsPost']);
Route::get('/user/account', ['before' => 'auth', 'uses' => 'UserController@account']);
Route::get('/image-report/{imageId}/{reasonId}', 'ImageController@report');
Route::get('/image-like/{imageId}/{action}', 'ImageController@like');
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
    Route::get('/user/delete/{id}', 'Admin\\UserController@delete');
    Route::get('/user/images/{id}', 'Admin\\UserController@images');
    Route::get('/images', 'Admin\\ImageController@index');
    Route::get('/image/delete/{id}', 'Admin\\ImageController@delete');
    Route::get('/image/edit/{id}', 'Admin\\ImageController@edit');
    Route::post('/image/edit/{id}', ['before' =>'csrf', 'uses' => 'Admin\\ImageController@editPost']);
    Route::get('/image/approve/{id}', 'Admin\\ImageController@approve');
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
    Route::get('/page/delete/{id}', 'Admin\\PageController@delete');
    Route::get('/ads', 'Admin\\AdController@index');
    Route::get('/ad/edit/{id}', 'Admin\\AdController@edit');
    Route::post('/ad/edit/{id}', ['before' => 'csrf', 'uses' => 'Admin\\AdController@editPost']);
    Route::get('/servers', 'Admin\\ServerController@index');
    Route::post('/servers', ['before' => 'csrf', 'uses' => 'Admin\\ServerController@add']);
    Route::get('/server/status-change/{id}', 'Admin\\ServerController@status');
    Route::post('/server/edit', ['before' => 'csrf', 'uses' => 'Admin\\ServerController@edit']);
    Route::get('/server/test/{id}', 'Admin\\ServerController@test');
});

Route::filter('adminAuth', function()
{
    if (!Session::has('ADMIN_USERNAME') || !Session::has('ADMIN_PASSWORD'))
        return Redirect::to('admin');
});
