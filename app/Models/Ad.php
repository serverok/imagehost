<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class Ad extends Model
{
    public static function show($name = '')
    {
        $name = trim($name);

        if (! empty($name)) {
            try {
                $ad = self::where('name', $name)->where('status', 'active')->first();
            } catch (QueryException $e) {
                // The table does not exist until an older site has been upgraded.
                return '';
            }

            if ($ad) return $ad->text;
        }

        return '';
    }
}
