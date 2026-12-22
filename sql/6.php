<?php

// Columns that some 1.0 and 1.1 installations are missing.
$sql = array();

if (! Schema::hasColumn('users', 'auth_by')) {
    $sql[] = "ALTER TABLE `users` ADD `auth_by` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `remember_token`;";
}

if (! Schema::hasColumn('users', 'auto')) {
    $sql[] = "ALTER TABLE `users` ADD `auto` int(11) NOT NULL DEFAULT '0';";
}

if (! Schema::hasColumn('images', 'server_id')) {
    $sql[] = "ALTER TABLE `images` ADD `server_id` int(11) NOT NULL DEFAULT '0' AFTER `ip`;";
}

return $sql;
