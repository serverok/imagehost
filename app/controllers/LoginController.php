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
            'email' => 'required|email',
        ], [
            'email.required' => 'Please enter an email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);
        if ($validator->fails()) {
            return Redirect::back()
                ->withInput(Input::except('password'))->withErrors($validator);
        } else {
            $email = Input::get('email');

            if (Throttle::tooMany('login', Net::getIP()) || Throttle::tooMany('login', $email)) {
                return Redirect::back()
                    ->with('flash_error', 'Too many failed logins. Please try again later.');
            }

            $userInfo = User::where('email', $email)->first();

            if (! $userInfo || ! Hash::check((string) Input::get('password'), $userInfo->password)) {
                Throttle::hit('login', Net::getIP());
                Throttle::hit('login', $email);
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
                Throttle::clear('login', $email);
                User::login($userInfo->id);
                return Redirect::to('/');
            }
        }
    }

    public function logout()
    {
        $userInfo = Auth::user();

        if (! $userInfo) {
            return Redirect::to('/');
        }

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
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return Redirect::back()
                ->withInput()->withErrors($validator);
        } elseif (Throttle::tooMany('recover', Net::getIP())) {
            return Redirect::back()
                ->with('flash_error', 'Too many requests. Please try again later.');
        } else {
            Throttle::hit('recover', Net::getIP());
            $userInfo = User::where('email', Input::get('email'))->first();

            // Inactive accounts must use the activation mail, suspended ones get nothing.
            if ($userInfo && $userInfo->status == 'active') {
                $verifyUrl = url('/reset-password/' . UserToken::create($userInfo, UserToken::RESET));

                Mail::send(['text' => 'emails.auth.recover'], [
                    'name' => $userInfo->name,
                    'verifyUrl' => $verifyUrl,
                ], function($message) use($userInfo) {
                    $message->to($userInfo->email, $userInfo->name)
                        ->subject('[ImageHost] Recover Password');
                });
            }

            return Redirect::to('/login')
                ->with('flash_message', 'If this address has an account, we have sent a mail with password reset link. Please check your mail.');
        }
    }

    public function reset($key)
    {
        $userInfo = UserToken::find(UserToken::RESET, $key);
        if (! $userInfo) {
            return Redirect::to('/login')
                ->with('flash_error', 'Invalid verification key.');
        }
        return View::make('login.reset', [
            'key' => $key,
        ]);
    }

    public function resetPost($key)
    {
        $userInfo = UserToken::find(UserToken::RESET, $key);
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
                ->withErrors($validator);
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