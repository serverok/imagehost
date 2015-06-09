<?php

namespace Admin;
use BaseController;
use View;
use Input;
use Settings;
use Redirect;
use Validator;
use Hash;

class SettingsController extends BaseController {

    public function index()
    {
        return View::make('admin.settings.index');
    }

    public function settingsPost()
    {
        Settings::put('site_name', Input::get('site_name'));
        Settings::put('meta_description', Input::get('meta_description'));
        Settings::put('meta_keywords', Input::get('meta_keywords'));
        Settings::put('admin_email', Input::get('admin_email'));
        Settings::put('thumb_width', Input::get('thumb_width'));
        Settings::put('thumb_height', Input::get('thumb_height'));
        Settings::put('num_popular_images', Input::get('num_popular_images'));
        Settings::put('addthis_pubid', Input::get('addthis_pubid'));
        Settings::put('facebook_app_id', Input::get('facebook_app_id'));
        Settings::put('facebook_app_secret', Input::get('facebook_app_secret'));
        Settings::put('google_client_id', Input::get('google_client_id'));
        Settings::put('google_client_secret', Input::get('google_client_secret'));
        Settings::put('disqus_shortname', Input::get('disqus_shortname'));

        return Redirect::to('/admin/settings')
            ->with('flash_message', 'Settings have been updated.');
    }

    public function changePassword()
    {
        return View::make('admin.settings.change_password');
    }

    public function changePasswordPost()
    {
        $validator = Validator::make(Input::all(), [
            'password_current' => 'required',
            'password_new' => 'required|min:6',
            'password_new_confirm' => 'required|same:password_new',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator);
        } else {
            if (! Hash::check(Input::get('password_current'), Settings::get('admin_pass'))) {
                return Redirect::back()
                    ->with('flash_error', 'Current password is invalid.');
            } else {
                Settings::put('admin_pass', Hash::make(Input::get('password_new')));
                return Redirect::to('/admin/settings')
                    ->with('flash_message', 'New password has been saved.');
            }
        }
    }
}