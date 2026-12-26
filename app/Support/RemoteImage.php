<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\IpUtils;

/**
 * Downloads an image from a visitor supplied URL without letting the visitor
 * reach the server itself, its private network or cloud metadata services.
 */
class RemoteImage
{
    const MAX_REDIRECTS = 3;

    private static $blocked = array(
        '0.0.0.0/8', '10.0.0.0/8', '100.64.0.0/10', '127.0.0.0/8',
        '169.254.0.0/16', '172.16.0.0/12', '192.0.0.0/24', '192.0.2.0/24',
        '192.88.99.0/24', '192.168.0.0/16', '198.18.0.0/15',
        '198.51.100.0/24', '203.0.113.0/24', '224.0.0.0/4', '240.0.0.0/4',
    );

    /**
     * @return string|false path of a temporary file, the caller must delete it
     */
    public static function download($url)
    {
        for ($i = 0; $i <= self::MAX_REDIRECTS; $i++) {
            $target = self::check($url);

            if (! $target) {
                return false;
            }

            $result = self::request($url, $target);

            if (! is_array($result)) {
                return $result;
            }

            $url = $result['redirect'];
        }

        return false;
    }

    public static function isPublicIp($ip)
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }

        return ! IpUtils::checkIp($ip, self::$blocked);
    }

    /**
     * @return array|false host, port and the verified IP to connect to
     */
    public static function check($url)
    {
        $parts = @parse_url($url);

        if (! $parts || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $ports = array('http' => 80, 'https' => 443);
        $scheme = strtolower($parts['scheme']);

        if (! isset($ports[$scheme])) {
            return false;
        }

        $port = isset($parts['port']) ? $parts['port'] : $ports[$scheme];

        if ($port != $ports[$scheme]) {
            return false;
        }

        $host = $parts['host'];

        if (! preg_match('/^[a-z0-9.-]+$/i', $host)) {
            return false;
        }

        $ips = @gethostbynamel($host);

        if (! $ips) {
            return false;
        }

        foreach ($ips as $ip) {
            if (! self::isPublicIp($ip)) {
                return false;
            }
        }

        return array('host' => $host, 'port' => $port, 'ip' => $ips[0]);
    }

    private static function request($url, $target)
    {
        $path = tempnam(storage_path('framework/cache'), 'url');
        $file = fopen($path, 'wb');
        $max = Config::get('security.max_upload_bytes', 3145728);
        $size = 0;

        $curl = curl_init($url);
        curl_setopt_array($curl, array(
            // Connect to the IP that was checked, a second DNS lookup could differ.
            CURLOPT_RESOLVE => array($target['host'] . ':' . $target['port'] . ':' . $target['ip']),
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_PROXY => '',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_USERAGENT => 'ImageHost',
            CURLOPT_WRITEFUNCTION => function($curl, $data) use ($file, $max, &$size) {
                $size += strlen($data);
                return ($size > $max) ? 0 : fwrite($file, $data);
            },
        ));

        $ok = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $redirect = curl_getinfo($curl, CURLINFO_REDIRECT_URL);
        $connectedIp = curl_getinfo($curl, CURLINFO_PRIMARY_IP);
        fclose($file);

        if ($ok && $status == 200 && $size > 0 && self::isPublicIp($connectedIp)) {
            return $path;
        }

        @unlink($path);

        if ($ok && $status >= 300 && $status < 400 && $redirect) {
            return array('redirect' => $redirect);
        }

        return false;
    }
}
