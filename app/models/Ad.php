<?php

class Ad extends Eloquent {

    public static function show($name = '')
    {
        $name = trim($name);

        if (! empty($name)) {
            $ad = self::where('name', $name)->where('status', 'active')->first();

            if ($ad) return $ad->text;
        }

        return '';
    }
}
