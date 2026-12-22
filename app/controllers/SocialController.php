<?php

class SocialController extends BaseController {

    public function facebook()
    {
        $facebookUserInfo = FacebookAuth::getUserInfo();

        if ($facebookUserInfo) {
            $email = $facebookUserInfo['email'];
            $name = $facebookUserInfo['name'];

            if (empty($email)) {
                return Redirect::to('/login')->with('flash_error', 'Your account has no verified email address.');
            }

            $userInfo = User::where('email', $email)->first();

            if ($userInfo && $userInfo->status == 'suspended') {
                return Redirect::to('/login')->with('flash_error', 'Your account has been suspended by Administrator.');
            }

            if ($userInfo) {
                $userInfo->auth_by = 'facebook';
                $userInfo->save();
            } else {
                $userInfo = new User();
                $userInfo->name = $name;
                $userInfo->email = $email;
                $userInfo->status = 'active';
                $userInfo->auth_by = 'facebook';
                $userInfo->save();
            }

            User::login($userInfo->id);
            Session::flash('flash_message', 'You have logged-in successfully.');
        }

        return Redirect::to('/');
    }

    public function google()
    {
        $state = Session::pull('google_oauth_state');

        // The state proves that this visitor started the login.
        if (! Input::has('code') || ! $state || $state !== Input::get('state')) {
            return Redirect::to('/');
        }

        $googleUserInfo = GoogleAuth::getUserInfo(Input::get('code'));

        if ($googleUserInfo) {
            $email = empty($googleUserInfo['verified_email']) ? '' : $googleUserInfo['email'];
            $name = $googleUserInfo['name'];

            if (empty($email)) {
                return Redirect::to('/login')->with('flash_error', 'Your account has no verified email address.');
            }

            $userInfo = User::where('email', $email)->first();

            if ($userInfo && $userInfo->status == 'suspended') {
                return Redirect::to('/login')->with('flash_error', 'Your account has been suspended by Administrator.');
            }

            if ($userInfo) {
                $userInfo->auth_by = 'google';
                $userInfo->save();
            } else {
                $userInfo = new User();
                $userInfo->name = $name;
                $userInfo->email = $email;
                $userInfo->status = 'active';
                $userInfo->auth_by = 'google';
                $userInfo->save();
            }

            User::login($userInfo->id);
            Session::flash('flash_message', 'You have logged-in successfully.');
        }

        return Redirect::to('/');
    }
}