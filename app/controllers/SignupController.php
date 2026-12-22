<?php

class SignupController extends BaseController {

    public function index()
    {
        $facebookLoginUrl = FacebookAuth::getLoginUrl();
        $googleLoginUrl = GoogleAuth::getLoginUrl();
        return View::make('signup.index', [
            'facebookLoginUrl' => $facebookLoginUrl,
            'googleLoginUrl' => $googleLoginUrl,
        ]);
    }

    public function post()
    {
        $validator = Validator::make(Input::all(), [
            'name' => 'required|between:5,50',
            'email' => 'required|email|max:50|unique:users,email',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'Enter your name.',
            'name.between' => 'Your name must be between 5 and 40 characters.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Invalid email address.',
            'email.unique' => 'Email address already in use. Click <a href="/login">here</a> to login.',
            'password.required' => 'Enter a password.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput(Input::except('password'))->withErrors($validator);
        } else {
            $userPassword = Input::get('password');
            $userPasswordHashed = Hash::make($userPassword);

            $user = new User;
            $user->name = Input::get('name');
            $user->email = Input::get('email');
            $user->password = $userPasswordHashed;
            $user->save();

            User::sendActivationMail($user->id);

            return Redirect::to('/')
                ->with('flash_message', '<h3>Your account has been created successfully.<br><small>We have sent an activation mail to the E-Mail address you provided. Please check it.</small></h3>');
        }
    }

    public function verify($key)
    {
        $userInfo = UserToken::find(UserToken::ACTIVATE, $key);

        if (! $userInfo || $userInfo->status != 'inactive') {
            return Redirect::to('/')
                ->with('flash_error', 'Invalid activation key. Click <a href="/signup/resend-activation">here</a> to resend activation mail.');
        } else {
            $userInfo->status = 'active';
            $userInfo->remember_token = '';
            $userInfo->save();

            return Redirect::to('/login')
                ->with('flash_message', 'Your account is now active. Login now.');
        }
    }

    public function resend()
    {
        if (! Session::has('inactive_user_email')) {
            return Redirect::to('/login');
        }
        $email = Session::get('inactive_user_email');
        return View::make('signup.resend', [
            'email' => $email,
        ]);
    }

    public function resendPost()
    {
        if (! Session::has('inactive_user_email')) {
            return Redirect::to('/login');
        }

        $userInfo = User::where('email', Session::get('inactive_user_email'))
                ->first();
        if (! $userInfo || $userInfo->status != 'inactive') {
            return Redirect::to('/login');
        }

        $validator = Validator::make(Input::all(), [
            'email' => 'required|email|unique:users,email,' . $userInfo->id,
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator)->withInput();
        } else {
            Session::forget('inactive_user_email');

            $userInfo->email = Input::get('email');
            $userInfo->save();

            User::sendActivationMail($userInfo->id);

            return Redirect::to('/login')
                ->with('flash_message', 'An activation mail has been sent. Please check your mail.');
        }
    }
}