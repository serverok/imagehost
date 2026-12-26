<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings;
use App\Support\Net;
use App\Support\Throttle;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * The session holds the current password hash, so changing the password
     * logs out every other admin session.
     */
    public static function isLoggedIn()
    {
        $name = Settings::get('admin_name');
        $pass = Settings::get('admin_pass');

        return $name && $pass
            && Session::get('ADMIN_USERNAME') === $name
            && Session::get('ADMIN_PASSWORD') === $pass;
    }

    public function index()
    {
        if (self::isLoggedIn()) {
            return Redirect::to('admin/home');
        }

        return View::make('admin.auth.login');
    }

    public function loginPost()
    {
        $validator = Validator::make(Request::all(), array(
            'username' => 'required',
            'password' => 'required'
        ));

        if ($validator->fails()) {
            return Redirect::back()
                ->with('flash_error', 'You must enter Username and Password.');
        }

        if (Throttle::tooMany('admin', Net::getIP())) {
            return Redirect::back()
                ->with('flash_error', 'Too many failed logins. Please try again later.');
        }

        $adminName = Settings::get('admin_name');
        $adminPass = Settings::get('admin_pass');
        $password = (string) Request::input('password');

        if ($adminPass && $adminName === Request::input('username') && Hash::check($password, $adminPass)) {
            Throttle::clear('admin', Net::getIP());
            Session::regenerate();
            Session::put('ADMIN_USERNAME', $adminName);
            Session::put('ADMIN_PASSWORD', $adminPass);

            // Older versions were installed with this well known password.
            if ($password === 'buyscripts') {
                Session::put('ADMIN_MUST_CHANGE_PASSWORD', 1);
            }

            return Redirect::to('admin/home');
        }

        Throttle::hit('admin', Net::getIP());

        return Redirect::back()
            ->with('flash_error', 'Invalid login details.');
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
        if (Throttle::tooMany('admin_recover', Net::getIP())) {
            return Redirect::to('/admin/forgot-password')
                ->with('flash_error', 'Too many requests. Please try again later.');
        }

        Throttle::hit('admin_recover', Net::getIP());

        $verifyKey = time() . '-' . bin2hex(random_bytes(20));
        $verifyUrl = url('/admin/password-reset/' . $verifyKey);

        $newAdminPassword = Str::random(16);

        Settings::put('password_reset_key', hash('sha256', $verifyKey) . '|' . Hash::make($newAdminPassword));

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

        $expires = (int) $key + 60 * Config::get('security.token_lifetime_minutes', 1440);

        if (count($resetKeyPasswordArr) == 2 && $expires > time()) {
            if ($resetKeyPasswordArr[0] === hash('sha256', $key)) {
                Settings::put('admin_pass', $resetKeyPasswordArr[1]);
                Settings::put('password_reset_key', '');
                return Redirect::to('/admin/forgot-password')
                    ->with('flash_message', 'New Admin password has been activated. You can now <a href="/admin/">login</a>.<br>You can change password by going to Admin -> Settings -> Change Password.');
            }
        }
        return Redirect::to('/admin/forgot-password')
            ->with('flash_error', 'Invalid attempt.');
    }
}
