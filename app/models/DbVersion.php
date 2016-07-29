<?php

class DbVersion extends Eloquent {

    public static function get()
    {
        $version = 1;

        if (Schema::hasTable('db_versions')) {
            $dbVersion = self::orderBy('id', 'desc')->first();

            if ($dbVersion) {
                $version = $dbVersion['file_id'];
            }
        }

        return $version;
    }

    public static function add($fileId = 0)
    {
        if (! $fileId) return false;

        $dbVersion = new self;
        $dbVersion->file_id = $fileId;
        $dbVersion->save();
    }
}
