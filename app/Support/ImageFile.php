<?php

namespace App\Support;

use Illuminate\Support\Facades\Config;

/**
 * Decides what an uploaded file is from its content. The name, extension and
 * mime type sent by the visitor are never used to name files on the server.
 */
class ImageFile
{
    private static $extensions = array(
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png',
        IMAGETYPE_GIF => 'gif',
    );

    /**
     * @return string|false safe extension, or false if this is not a usable image
     */
    public static function detectExtension($path)
    {
        $info = @getimagesize($path);

        if (! $info || ! isset(self::$extensions[$info[2]])) {
            return false;
        }

        if ($info[0] < 1 || $info[1] < 1) {
            return false;
        }

        if ($info[0] * $info[1] > Config::get('security.max_image_pixels', 25000000)) {
            return false;
        }

        // The header alone can be faked, so make sure the image really decodes.
        switch ($info[2]) {
            case IMAGETYPE_JPEG: $image = @imagecreatefromjpeg($path); break;
            case IMAGETYPE_PNG: $image = @imagecreatefrompng($path); break;
            default: $image = @imagecreatefromgif($path);
        }

        if (! $image) {
            return false;
        }


        return self::$extensions[$info[2]];
    }

    /**
     * Original file name, for display only.
     */
    public static function displayName($name)
    {
        $name = basename(str_replace('\\', '/', (string) $name));
        $name = @iconv('UTF-8', 'UTF-8//IGNORE', $name);
        // The table is utf8, which cannot store emoji.
        $name = trim((string) preg_replace('/[\x00-\x1F\x7F]|[\x{10000}-\x{10FFFF}]/u', '', $name));

        return ($name === '') ? 'image' : mb_substr($name, 0, 200, 'UTF-8');
    }
}
