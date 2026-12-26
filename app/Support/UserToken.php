<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Config;

/**
 * One time links sent by email. Only a hash is stored, each link works for one
 * purpose, and it expires.
 */
class UserToken
{
    const ACTIVATE = 'activate';
    const RESET = 'reset';

    public static function create($user, $purpose)
    {
        $token = time() . '-' . bin2hex(random_bytes(20));
        $user->remember_token = self::hash($purpose, $token);
        $user->save();

        return $token;
    }

    public static function find($purpose, $token)
    {
        if (! preg_match('/^(\d{10})-[0-9a-f]{40}$/', (string) $token, $match)) {
            return null;
        }

        if ($match[1] < time() - 60 * Config::get('security.token_lifetime_minutes', 1440)) {
            return null;
        }

        return User::where('remember_token', self::hash($purpose, $token))->first();
    }

    private static function hash($purpose, $token)
    {
        return $purpose . ':' . hash('sha256', $token);
    }
}
