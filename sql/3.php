<?php

return array(

    "CREATE TABLE IF NOT EXISTS `db_versions` (
    `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `file_id` int(11) NOT NULL DEFAULT '0',
    `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
    `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
    PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;",

);
