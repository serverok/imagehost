<?php

class Ad extends Eloquent {

    public static function show($name = '')
    {
        $name = trim($name);

        if (! empty($name)) {
            try {
                $ad = self::where('name', $name)->where('status', 'active')->first();
            } catch (Illuminate\Database\QueryException $e) {
                // The table does not exist until an older site has been upgraded.
                return '';
            }

            if ($ad) return $ad->text;
        }

        return '';
    }
}
