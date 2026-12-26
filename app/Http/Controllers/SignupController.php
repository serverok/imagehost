<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\SocialLogin;
use App\Support\UserToken;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class SignupController extends Controller
{
    public function index()
    {
        $facebookLoginUrl = SocialLogin::url('facebook');
        $googleLoginUrl = SocialLogin::url('google');
        return View::make('signup.index', [
            'facebookLoginUrl' => $facebookLoginUrl,
            'googleLoginUrl' => $googleLoginUrl,
        ]);
    }

    public function post()
    {
        $validator = Validator::make(Request::all(), [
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
                ->withInput(Request::except('password'))->withErrors($validator);
        } else {
            $userPassword = Request::input('password');
            $userPasswordHashed = Hash::make($userPassword);

            $user = new User;
            $user->name = Request::input('name');
            $user->email = Request::input('email');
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

        $validator = Validator::make(Request::all(), [
            'email' => 'required|email|unique:users,email,' . $userInfo->id,
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withErrors($validator)->withInput();
        } else {
            Session::forget('inactive_user_email');

            $userInfo->email = Request::input('email');
            $userInfo->save();

            User::sendActivationMail($userInfo->id);

            return Redirect::to('/login')
                ->with('flash_message', 'An activation mail has been sent. Please check your mail.');
        }
    }
}
