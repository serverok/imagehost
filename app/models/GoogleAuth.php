<?php

class GoogleAuth {

    public static function getLoginUrl()
    {
        if (! Config::get('google-oauth-laravel4.consumers.Google.client_id') || ! Config::get('google-oauth-laravel4.consumers.Google.client_secret')) {
            return false;
        }
        return GoogleOAuth::getAuthorizationUri();
    }

    public static function getUserInfo($code)
    {
        $googleService = GoogleOAuth::consumer();
        $googleService->requestAccessToken($code);

        if(! GoogleOAuth::hasAuthorized()){
            Log::error('Not authorized by Google yet.');
            return false;
        }

        $userInfo = json_decode($googleService->request( 'https://www.googleapis.com/oauth2/v1/userinfo' ), true);
        return $userInfo;
    }

    public static function getLogoutUrl()
    {
        $logoutUrl = 'https://www.google.com/accounts/Logout?continue=https://appengine.google.com/_ah/logout?continue=' . url('/logout');
        return $logoutUrl;
    }
}