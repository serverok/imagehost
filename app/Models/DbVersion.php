<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DbVersion extends Model
{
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
