<?php

namespace App\Support;

use App\Models\Settings;

/**
 * Uses the mail settings from the admin area.
 */
class MailSettings
{
    public static $drivers = [
        'smtp' => 'SMTP',
        'mail' => 'Mail',
        'sendmail' => 'Sendmail',
        'log' => 'Log (for local development, don\'t use it in live sites)',
    ];

    public static function apply()
    {
        $driver = Settings::get('mail_driver', 'mail');

        config([
            // Mailgun and Mandrill of version 1 never had a place to enter their keys.
            'mail.default' => isset(self::$drivers[$driver]) ? $driver : 'mail',
            'mail.mailers.mail' => ['transport' => 'mail'],
            'mail.mailers.smtp' => [
                'transport' => 'smtp',
                'host' => Settings::get('smtp_host') ?: 'localhost',
                'port' => (int) Settings::get('smtp_port', 587) ?: 587,
                'username' => Settings::get('smtp_username') ?: null,
                'password' => Settings::get('smtp_password') ?: null,
                'require_tls' => true,
                'timeout' => 20,
            ],
            'mail.from.name' => Settings::get('site_name') ?: 'ImageHost',
            'mail.from.address' => Settings::get('admin_email'),
        ]);
    }
}
