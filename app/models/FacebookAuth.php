<?php

session_start();

use Facebook\FacebookSession;
use Facebook\FacebookRedirectLoginHelper;
use Facebook\FacebookRequest;
use Facebook\GraphUser;

class FacebookAuth {

    public static function getLoginUrl()
    {
        $appId = Settings::get('facebook_app_id');
        $appSecret = Settings::get('facebook_app_secret');

        if (! $appId || ! $appSecret) {
            return false;
        }

        $callbackUrl = url('/social/facebook');
        FacebookSession::setDefaultApplication($appId, $appSecret);
        $helper = new FacebookRedirectLoginHelper($callbackUrl);
        $loginUrl = $helper->getLoginUrl(['scope' => 'public_profile, email']);
        return $loginUrl;
    }

    public static function getUserInfo()
    {
        $appId = Settings::get('facebook_app_id');
        $appSecret = Settings::get('facebook_app_secret');
        $callbackUrl = url('/social/facebook');
        FacebookSession::setDefaultApplication($appId, $appSecret);
        $helper = new FacebookRedirectLoginHelper($callbackUrl);

        try {
            $session = $helper->getSessionFromRedirect();
        } catch(FacebookRequestException $ex) {
            Log::error('Exception occured: ' . $ex->getMessage());
        } catch(\Exception $ex) {
            Log::error('Exception occured: ' . $ex->getMessage());
        }

        if (isset($session)) {
            try {
                $user_profile = (new FacebookRequest(
                    $session, 'GET', '/me?fields=id,email,name'
                ))->execute()->getGraphObject(GraphUser::className());

                $userInfo = [];
                $userInfo['email'] = $user_profile->getEmail();
                $userInfo['name'] = $user_profile->getName();

                Session::put('access_token', $session->getToken());

                return $userInfo;
            } catch(FacebookRequestException $e) {
                Log::error('Exception occured: ' . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    public static function getLogoutUrl()
    {
        $appId = Settings::get('facebook_app_id');
        $appSecret = Settings::get('facebook_app_secret');
        $callbackUrl = url('/logout');
        FacebookSession::setDefaultApplication($appId, $appSecret);
        $helper = new FacebookRedirectLoginHelper($callbackUrl);

        if (! Session::has('access_token')) {
            Log::error('Access token not found.');
            return false;
        }

        $session = new FacebookSession(Session::get('access_token'));

        try {
            $logoutUrl = $helper->getLogoutUrl($session, $callbackUrl);
            Session::forget('access_token');
            return $logoutUrl;
        } catch(Exception $ex) {
            Log::error('Exception occured: ' . $ex->getMessage());
            return false;
        }
    }
}