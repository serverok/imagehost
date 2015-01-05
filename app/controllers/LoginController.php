<?php

class LoginController extends BaseController {

    public function index()
    {
        return View::make('login.index');
    }

    public function post()
    {
        $validator = Validator::make(Input::all(), [
            'email' => 'required|email|exists:users',
        ], [
            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'Email address not found.',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $userInfo = User::where('email', Input::get('email'))->first();

            if (! Hash::check(Input::get('password'), $userInfo->password)) {
                return Redirect::back()
                    ->with('flash_error', 'Invalid E-Mail address or Password provided.');
            } elseif ($userInfo->status == 'inactive') {
                Session::put('inactive_user_email', $userInfo->email);
                return Redirect::back()
                    ->with('flash_error', 'Your account is now inactive. Please check the activation mail we sent.<br>Click <a href="/signup/resend-activation">here</a> to resend activation mail.');
            } elseif ($userInfo->status == 'suspended') {
                return Redirect::back()
                    ->with('flash_error', 'Your account has been suspended by Administrator.');
            } else {
                User::login($userInfo->id);
                return Redirect::to('/');
            }
        }
    }

    public function logout()
    {
        User::logout();
        return Redirect::to('/');
    }
}