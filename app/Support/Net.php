<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\IpUtils;

class Net
{
    /**
     * Visitor IP. Forwarded headers are used only when the request comes from
     * a proxy listed in config/security.php, because anyone can send them.
     */
    public static function getIP()
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        $proxies = Config::get('security.trusted_proxies', array());

        if (! $proxies || ! IpUtils::checkIp($ip, $proxies)) {
            return $ip;
        }

        if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $forwarded = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // The last address is the one our own proxy added.
            $all = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $forwarded = end($all);
        } else {
            return $ip;
        }

        $forwarded = trim($forwarded);

        return filter_var($forwarded, FILTER_VALIDATE_IP) ? $forwarded : $ip;
    }
}
