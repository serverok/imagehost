<?php

namespace App\Support;

use App\Models\Settings;
use Laravel\Socialite\Facades\Socialite;

/**
 * Login with Facebook and Google, with the keys from the admin area.
 */
class SocialLogin
{
    private static $settings = [
        'facebook' => ['facebook_app_id', 'facebook_app_secret'],
        'google' => ['google_client_id', 'google_client_secret'],
    ];

    public static function isEnabled($provider)
    {
        [$id, $secret] = self::$settings[$provider];

        return Settings::get($id) && Settings::get($secret);
    }

    /**
     * @return string|false link for the login page
     */
    public static function url($provider)
    {
        return self::isEnabled($provider) ? url('/social/' . $provider) : false;
    }

    public static function driver($provider)
    {
        [$id, $secret] = self::$settings[$provider];

        config(['services.' . $provider => [
            'client_id' => Settings::get($id),
            'client_secret' => Settings::get($secret),
            'redirect' => url('/social/' . $provider),
        ]]);

        return Socialite::driver($provider);
    }
}
