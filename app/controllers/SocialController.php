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
}