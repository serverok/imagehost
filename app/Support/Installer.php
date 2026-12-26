<?php

namespace App\Support;

use App\Models\DbVersion;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Throwable;

class Installer
{
    public static function lockFile()
    {
        return storage_path('meta/installed.php');
    }

    public static function isConfigured()
    {
        return Config::get('database.connections.mysql.database') != '';
    }

    /**
     * Once installed, the web installer must never run again. If the state is
     * not certain (for example the database is down), treat it as installed.
     */
    public static function isInstalled()
    {
        if (File::exists(self::lockFile())) {
            return true;
        }

        if (! self::isConfigured()) {
            return false;
        }

        try {
            $installed = Schema::hasTable('settings');
        } catch (Throwable) {
            return true;
        }

        if ($installed) {
            self::lock();
        }

        return $installed;
    }

    public static function lock()
    {
        @file_put_contents(self::lockFile(), "<?php // ImageHost is installed. Do not delete this file.\n");
    }

    /**
     * Save the database login as PHP literals, so a quote in a value cannot
     * break out and become code, and a browser never shows the file.
     */
    public static function saveDatabase(array $login)
    {
        $file = storage_path('meta/database.php');

        File::put($file, "<?php\n\nreturn " . var_export($login, true) . ";\n");
        @chmod($file, 0600);

        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($file, true);
        }
    }

    /**
     * Run the files in the sql folder that are newer than this version.
     */
    public static function runSql($version)
    {
        while (File::exists($file = base_path('sql/' . ($version + 1) . '.php'))) {
            foreach (File::getRequire($file) as $sql) {
                DB::unprepared($sql);
            }

            $version++;

            // The table for the version numbers is made by file 3.
            if ($version == 3) {
                array_map([DbVersion::class, 'add'], [1, 2, 3]);
            } elseif ($version > 3) {
                DbVersion::add($version);
            }
        }
    }
}
