<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Support\MailSettings;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class SettingsController extends Controller
{
    public function index()
    {
        return View::make('admin.settings.index');
    }

    public function settingsPost()
    {
        Settings::put('site_name', Request::input('site_name'));
        Settings::put('meta_description', Request::input('meta_description'));
        Settings::put('meta_keywords', Request::input('meta_keywords'));
        Settings::put('admin_email', Request::input('admin_email'));
        Settings::put('thumb_width', Request::input('thumb_width'));
        Settings::put('thumb_height', Request::input('thumb_height'));
        Settings::put('num_popular_images', Request::input('num_popular_images'));
        Settings::put('addthis_pubid', Request::input('addthis_pubid'));
        Settings::put('facebook_app_id', Request::input('facebook_app_id'));
        Settings::put('facebook_app_secret', Request::input('facebook_app_secret'));
        Settings::put('google_client_id', Request::input('google_client_id'));
        Settings::put('google_client_secret', Request::input('google_client_secret'));
        Settings::put('disqus_shortname', Request::input('disqus_shortname'));
        Settings::put('auto_approve_images', Request::input('auto_approve_images'));
        Settings::put('upload_make_anonymous_user', Request::input('upload_make_anonymous_user'));

        return Redirect::to('/admin/settings')
            ->with('flash_message', 'Settings have been updated.');
    }

    public function changePassword()
    {
        return View::make('admin.settings.change_password');
    }

    public function changePasswordPost()
    {
        $validator = Validator::make(Request::all(), [
            'password_current' => 'required',
            'password_new' => 'required|min:8|not_in:buyscripts',
            'password_new_confirm' => 'required|same:password_new',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator);
        } else {
            if (! Hash::check(Request::input('password_current'), Settings::get('admin_pass'))) {
                return Redirect::back()
                    ->with('flash_error', 'Current password is invalid.');
            } else {
                Settings::put('admin_pass', Hash::make(Request::input('password_new')));
                Session::put('ADMIN_PASSWORD', Settings::get('admin_pass'));
                Session::forget('ADMIN_MUST_CHANGE_PASSWORD');
                return Redirect::to('/admin/settings')
                    ->with('flash_message', 'New password has been saved.');
            }
        }
    }

    public function mail()
    {
        return View::make('admin.settings.mail', [
            'mailDrivers' => MailSettings::$drivers,
        ]);
    }

    public function mailPost()
    {
        Settings::put('mail_driver', Request::input('mail_driver'));
        Settings::put('smtp_host', Request::input('smtp_host'));
        Settings::put('smtp_port', Request::input('smtp_port'));
        Settings::put('smtp_username', Request::input('smtp_username'));
        Settings::put('smtp_password', Request::input('smtp_password'));
        return Redirect::to('admin/mail-settings')->with('flash_message', 'Mail settings updated.');
    }
}
