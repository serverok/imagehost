<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    public static function get($settingName, $default = false)
    {
        $setting = self::where('name', $settingName)->first();

        if (! $setting) {
            return $default;
        } else {
            return $setting->value;
        }
    }

    public static function put($settingName, $value)
    {
        $setting = self::get($settingName);

       if ($setting === false) {
            $setting = new self;
            $setting->name = $settingName;
            $setting->value = (string) $value;
            $setting->save();
        } else {
            $setting = self::where('name', $settingName)->first();
            $setting->value = (string) $value;
            $setting->save();
        }
    }
}
