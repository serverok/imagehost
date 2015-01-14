<?php

namespace Admin;
use BaseController;
use View;
use Input;
use Settings;
use Hash;
use Session;
use Validator;
use Redirect;
use Mail;
use Net;

class AuthController extends BaseController {

    public function index()
    {
        $adminName = Settings::get('admin_name');
        $adminPass = Settings::get('admin_pass');

        if (!$adminName || !$adminPass) {
            $adminName = 'admin';
            $adminPass = Hash::make('buyscripts');
            Settings::put('admin_name', $adminName);
            Settings::put('admin_pass', $adminPass);
        }

        if (Session::has('ADMIN_USERNAME') && Session::has('ADMIN_PASSWORD')) {
            if ($adminName == Session::get('ADMIN_USERNAME')) {
                if ($adminPass == Session::get('ADMIN_PASSWORD')) {
                    return Redirect::to('admin/home');
                }
            }
        }

        return View::make('admin.auth.login');
    }

    public function loginPost()
    {
        $validator = Validator::make(Input::all(), array(
            'username' => 'required',
            'password' => 'required'
        ));

        if ($validator->fails()) {
            return Redirect::back()
                ->with('flash_error', 'You must enter Username and Password.');
        } else {
            if (Settings::get('admin_name') == Input::get('username')) {
                if (Hash::check(Input::get('password'), Settings::get('admin_pass'))) {
                    Session::put('ADMIN_USERNAME', Settings::get('admin_name'));
                    Session::put('ADMIN_PASSWORD', Settings::get('admin_pass'));
                    return Redirect::to('admin/home');
                }
            }
            return Redirect::back()
                ->with('flash_error', 'Invalid login details.');
        }
    }

    public function logout()
    {
        Session::forget('ADMIN_USERNAME');
        Session::forget('ADMIN_PASSWORD');
        return Redirect::to('/admin');
    }

    public function forgotPassword()
    {
        return View::make('admin.auth.forgot_password');
    }

    public function forgotPasswordPost()
    {
        $verifyKey = str_random(30);
        $verifyUrl = url('/admin/password-reset/' . $verifyKey);

        $newAdminPassword = str_random(8);

        Settings::put('password_reset_key', $verifyKey . '|' .  $newAdminPassword);

        Mail::send(['text' => 'admin.emails.reset_password'], [
            'adminName' => 'admin',
            'adminPassword' => $newAdminPassword,
            'verifyUrl' => $verifyUrl,
            'ip' => Net::getIP(),
            'site_name' => Settings::get('site_name'),
        ], function($message) {
            $message->to(Settings::get('admin_email'), Settings::get('site_name'))
                ->subject('[' . Settings::get('site_name') . '] -  Admin Password Changed');
        });

        return Redirect::to('/admin/forgot-password')
            ->with('flash_message', 'Email sent to your admin email address with password reset information.');
    }

    public function resetPassword($key)
    {
        $resetKeyPassword = Settings::get('password_reset_key');
        $resetKeyPasswordArr = explode('|', $resetKeyPassword);

        if (isset($resetKeyPasswordArr[0]) && isset($resetKeyPasswordArr[1])) {
            if ($resetKeyPasswordArr[0] == $key) {
                Settings::put('admin_pass', Hash::make($resetKeyPasswordArr[1]));
                Settings::put('password_reset_key', '');
                return Redirect::to('/admin/forgot-password')
                    ->with('flash_message', 'New Admin password has been activated. You can now <a href="/admin/">login</a>.<br>You can change password by going to Admin -> Settings -> Change Password.');
            }
        }
        return Redirect::to('/admin/forgot-password')
            ->with('flash_error', 'Invalid attempt.');
    }
}
