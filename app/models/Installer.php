<?php

class Installer {

    public static function lockFile()
    {
        return storage_path('meta/installed.php');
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

        if (File::size(app_path('config/database.php')) < 2048) {
            return false;
        }

        try {
            $installed = Schema::hasTable('settings');
        } catch (Exception $e) {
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
     * Put the database login into the config file as PHP string literals, so a
     * quote in a value cannot break out and become code.
     */
    public static function databaseConfig($sample, $name, $username, $password)
    {
        return strtr($sample, array(
            "'database'  => 'forge'," => "'database'  => " . var_export((string) $name, true) . ',',
            "'username'  => 'forge'," => "'username'  => " . var_export((string) $username, true) . ',',
            "'password'  => ''," => "'password'  => " . var_export((string) $password, true) . ',',
        ));
    }
}
