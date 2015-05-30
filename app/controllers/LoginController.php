<?php

class LoginController extends BaseController {

    public function index()
    {
        $facebookLoginUrl = FacebookAuth::getLoginUrl();
        $googleLoginUrl = GoogleAuth::getLoginUrl();
        return View::make('login.index', [
            'facebookLoginUrl' => $facebookLoginUrl,
            'googleLoginUrl' => $googleLoginUrl,
        ]);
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
        $userInfo = Auth::user();

        if ($userInfo->auth_by == 'facebook') {
            $logoutUrl = FacebookAuth::getLogoutUrl();
            if ($logoutUrl) {
                $userInfo->auth_by = '';
                $userInfo->save();
                return Redirect::to($logoutUrl);
            }
        } else if ($userInfo->auth_by == 'google') {
            $logoutUrl = GoogleAuth::getLogoutUrl();
            $userInfo->auth_by = '';
            $userInfo->save();
            return Redirect::to($logoutUrl);
        }

        User::logout();
        return Redirect::to('/');
    }

    public function recover()
    {
        return View::make('login.recover');
    }

    public function recoverPost()
    {
        $validator = Validator::make(Input::all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $userInfo = User::where('email', Input::get('email'))->first();

            $verifyKey = str_random(30);
            $verifyUrl = url('/reset-password/' . $verifyKey);

            $userInfo->remember_token = $verifyKey;
            $userInfo->save();

            Mail::send(['text' => 'emails.auth.recover'], [
                'name' => $userInfo->name,
                'verifyUrl' => $verifyUrl,
            ], function($message) use($userInfo) {
                $message->to($userInfo->email, $userInfo->name)
                    ->subject('[ImageHost] Recover Password');
            });

            return Redirect::to('/login')
                ->with('flash_message', 'We have sent a mail to the address you provided with password reset link. Please check your mail.');
        }
    }

    public function reset($key)
    {
        $userInfo = User::where('remember_token', $key)->first();
        if (! $userInfo) {
            return Redirect::to('/login')
                ->with('flash_error', 'Invalid verification key.');
        }
        return View::make('login.reset', [
            'userInfo' => $userInfo,
        ]);
    }

    public function resetPost($key)
    {
        $userInfo = User::where('remember_token', $key)->first();
        if (! $userInfo) {
            return Redirect::to('/login')
                ->with('flash_error', 'Invalid verification key.');
        }

        $validator = Validator::make(Input::all(), [
            'password' => 'required|min:8',
            'password_confirm' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } else {
            $passwordHashed = Hash::make(Input::get('password'));

            $userInfo->password = $passwordHashed;
            $userInfo->remember_token = '';
            $userInfo->save();

            return Redirect::to('/login')
                ->with('flash_message', 'New password has been saved.');
        }
    }
}