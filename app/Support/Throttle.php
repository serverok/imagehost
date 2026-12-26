<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

/**
 * Counts recent failures (logins, reset mails) in the application cache.
 */
class Throttle
{
    private static function key($action, $id)
    {
        return 'throttle_' . $action . '_' . sha1(strtolower($id));
    }

    private static function recent($key)
    {
        $since = time() - 60 * Config::get('security.login_window_minutes', 15);

        return array_filter((array) Cache::get($key, array()), function($time) use ($since) {
            return $time > $since;
        });
    }

    public static function tooMany($action, $id)
    {
        return count(self::recent(self::key($action, $id))) >= Config::get('security.login_attempts', 10);
    }

    public static function hit($action, $id)
    {
        $key = self::key($action, $id);
        $times = self::recent($key);
        $times[] = time();
        Cache::put($key, $times, 60 * Config::get('security.login_window_minutes', 15));
    }

    public static function clear($action, $id)
    {
        Cache::forget(self::key($action, $id));
    }
}
