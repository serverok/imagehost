<?php

/*
| The installer saves the database login in storage/meta/database.php.
| Sites upgraded from 1.x can keep their old app/config/database.php.
*/
$site = [];
$saved = __DIR__.'/../storage/meta/database.php';
$legacy = __DIR__.'/../app/config/database.php';

if (is_file($saved)) {
    $site = require $saved;
} elseif (is_file($legacy) && filesize($legacy) > 0) {
    $old = require $legacy;
    $site = array_intersect_key(
        $old['connections'][$old['default'] ?? 'mysql'] ?? [],
        array_flip(['host', 'port', 'unix_socket', 'database', 'username', 'password', 'prefix'])
    );
}

return [
    'default' => 'mysql',

    'connections' => [
        'mysql' => array_merge([
            'driver' => 'mysql',
            'host' => 'localhost',
            'port' => '3306',
            'database' => '',
            'username' => '',
            'password' => '',
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            // Strict, except that the tables use 0000-00-00 as the default date.
            'modes' => ['STRICT_TRANS_TABLES', 'ERROR_FOR_DIVISION_BY_ZERO', 'NO_ENGINE_SUBSTITUTION'],
        ], $site),
    ],
];
