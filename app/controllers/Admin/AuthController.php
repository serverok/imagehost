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
}
