<?php

return array(

    /*
    | Table structure for table `images`
    */

    "CREATE TABLE IF NOT EXISTS `images` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `user_id` int(11) NOT NULL,
      `file_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `file_extn` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
      `file_size` int(11) NOT NULL,
      `folder` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
      `status` enum('active','inactive','deleted') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'active',
      `type` enum('public','private') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'public',
      `views` int(11) NOT NULL DEFAULT '0',
      `adult` int(11) NOT NULL DEFAULT '0',
      `ip` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",

    /*
    | Table structure for table `likes`
    */

    "CREATE TABLE IF NOT EXISTS `likes` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `image_id` int(11) NOT NULL,
      `user_id` int(11) NOT NULL,
      `like` int(11) NOT NULL,
      `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",

    /*
    | Table structure for table `pages`
    */

    "CREATE TABLE IF NOT EXISTS `pages` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `content` text COLLATE utf8_unicode_ci NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",

    /*
    | Dumping data for table `pages`
    */

    "INSERT INTO `pages` (`id`, `name`, `title`, `content`, `created_at`, `updated_at`) VALUES
    (1, 'terms-of-service', 'Terms of Service', 'Terms of Service', '2015-01-28 03:10:59', '2015-01-28 03:17:10'),
    (3, 'privacy-policy', 'Privacy Policy', 'Privacy Policy', '2015-01-28 03:16:37', '2015-01-28 03:16:37'),
    (4, 'contact', 'Contact Us', 'Contact Us', '2015-01-28 03:17:02', '2015-01-28 03:17:02');",

    /*
    | Table structure for table `settings`
    */

    "CREATE TABLE IF NOT EXISTS `settings` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `value` text COLLATE utf8_unicode_ci NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",

    /*
    | Dumping data for table `settings`
    */

    "INSERT INTO `settings` (`id`, `name`, `value`, `created_at`, `updated_at`) VALUES
    (1, 'admin_name', 'admin', '2015-01-10 00:59:28', '2015-01-10 00:59:28'),
    (2, 'admin_pass', '', '2015-01-10 00:59:29', '2015-01-13 23:18:54'),
    (3, 'site_name', 'Image Host', '2015-01-12 00:35:06', '2015-01-12 00:35:06'),
    (4, 'meta_description', 'Upload your images free', '2015-01-12 00:35:06', '2015-01-12 00:35:06'),
    (5, 'meta_keywords', 'image hosting, upload images, upload free', '2015-01-12 00:35:06', '2015-01-12 00:35:06'),
    (7, 'admin_email', 'info@yourdomainname.com', '2015-01-13 22:19:36', '2015-01-13 22:19:36'),
    (8, 'password_reset_key', '', '2015-01-13 22:51:46', '2015-01-13 23:18:11'),
    (11, 'thumb_width', '300', '2015-01-20 23:53:09', '2015-01-20 23:53:09'),
    (12, 'thumb_height', '300', '2015-01-20 23:53:09', '2015-01-20 23:53:09'),
    (13, 'num_popular_images', '18', '2015-01-29 04:31:10', '2015-01-29 04:37:22');",

    /*
    | Table structure for table `spam_reports`
    */

    "CREATE TABLE IF NOT EXISTS `spam_reports` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `image_id` int(11) NOT NULL,
      `reason_id` int(11) NOT NULL DEFAULT '1',
      `ip` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",

    /*
    | Table structure for table `users`
    */

    "CREATE TABLE IF NOT EXISTS `users` (
      `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
      `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
      `email` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
      `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
      `status` enum('active','inactive','suspended') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'inactive',
      `default_image_privacy` enum('public','private') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'public',
      `remember_token` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
      `auth_by` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ;",


);
