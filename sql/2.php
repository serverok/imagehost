<?php

return array(

    "ALTER TABLE `images` CHANGE `status` `status` ENUM('active','inactive','deleted','pending') CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL DEFAULT 'active';",

    "INSERT INTO `settings` (`id`, `name`, `value`, `created_at`, `updated_at`) VALUES (NULL, 'auto_approve_images', '1', '2016-07-27 04:04:00', '2016-07-27 04:04:00');",
);
