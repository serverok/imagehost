<?php

class SocialController extends BaseController {

    public function facebook()
    {
        $facebookUserInfo = FacebookAuth::getUserInfo();

        if ($facebookUserInfo) {
            $email = $facebookUserInfo['email'];
            $name = $facebookUserInfo['name'];

            $userInfo = User::where('email', $email)->first();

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
        if(! Input::has('code')){
            return Redirect::to('/');
        }

        $googleUserInfo = GoogleAuth::getUserInfo(Input::get('code'));

        if ($googleUserInfo) {
            $email = $googleUserInfo['email'];
            $name = $googleUserInfo['name'];

            $userInfo = User::where('email', $email)->first();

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