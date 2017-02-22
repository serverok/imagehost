<?php

return array(
    "CREATE TABLE `servers` (
    `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `url` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `folder` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `status` enum('enabled','disabled') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'disabled',
    `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
    `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
     PRIMARY KEY (`id`)
     ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;",

    "ALTER TABLE `images` ADD `server_id` int(11) NOT NULL DEFAULT '0' AFTER `ip`;",
);
