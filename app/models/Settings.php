<?php

class Settings extends Eloquent {

    public static function get($settingName)
    {
        $setting = self::where('name', $settingName)->first();

        if (! $setting) {
            return false;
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
            $setting->value = $value;
            $setting->save();
        } else {
            $setting = self::where('name', $settingName)->first();
            $setting->value = $value;
            $setting->save();
        }
    }
}
