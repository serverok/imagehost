<?php

return array(

    "CREATE TABLE `ads` (
    `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
    `text` text COLLATE utf8_unicode_ci NOT NULL,
    `status` enum('active','inactive') COLLATE utf8_unicode_ci NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
    `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
     PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;",

    "INSERT INTO `ads` (`id`, `name`, `text`, `status`, `created_at`, `updated_at`) VALUES
    (NULL, 'banner_top', '<p class=\"text-center\"><img src=\"/images/placeholder-horizontal.png\" width=\"728px\" height=\"90px\" style=\"max-width: 100%;\"></p>', 'active', '2017-01-09 05:01:08', '2017-01-09 05:01:08'),
    (NULL, 'banner_bottom', '<p class=\"text-center\"><img src=\"/images/placeholder-horizontal.png\" width=\"728px\" height=\"90px\" style=\"max-width: 100%;\"></p>', 'active', '2017-01-09 05:01:08', '2017-01-09 05:01:08'),
    (NULL, 'right_box', '<p class=\"text-center\"><img src=\"/images/placeholder-vertical.png\" width=\"300px\" height=\"250px\" style=\"max-width: 100%;\"></p>', 'active', '2017-01-09 05:01:08', '2017-01-09 05:01:08');",

);
