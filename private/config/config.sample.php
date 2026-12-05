<?php
declare(strict_types=1);

/**
 * Darsenne Private Configuration Sample
 *
 * Copy this file to `private/config/config.php` outside `public_html`
 * and fill in your production Hostinger values. Never upload `config.php`
 * inside `public_html` or commit real credentials to version control.
 */
return [
    'app' => [
        // Allowed values: 'production', 'staging', 'local'
        // Staging and local automatically emit X-Robots-Tag: noindex, nofollow.
        'env' => 'production',
        'canonical_origin' => 'https://darsenne.co.in',
        // Respects hPanel reverse-proxy / HTTPS headers without redirect loops.
        'enforce_https' => true,
        // Redirects www.darsenne.co.in -> darsenne.co.in when env === 'production'.
        'enforce_canonical_host' => true,
        // Keep false in production so stack traces never leak to visitors.
        'debug' => false,
        // Optional HTTP Basic Auth for non-public staging previews (leave null in production).
        'staging_basic_auth' => null,
        // Example for staging:
        // 'staging_basic_auth' => ['user' => 'preview', 'password_hash' => '$2y$10$...'],
    ],

    'db' => [
        // Production Hostinger uses 'mysql' (covers MySQL and MariaDB via PDO).
        'driver' => 'mysql',
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'u000000000_darsenne',
        'user' => 'u000000000_darsenne_u',
        'pass' => 'CHANGE_ME_STRONG_DB_PASSWORD',
        'charset' => 'utf8mb4',
        // Used only when driver === 'sqlite' for local development/testing.
        'sqlite_path' => __DIR__ . '/../storage/local-preview.sqlite',
    ],

    'smtp' => [
        // Transport: 'smtp' (PHPMailer authenticated SMTP) or 'file' (local test sink only).
        'transport' => 'smtp',
        // Hostinger Email defaults: host 'smtp.hostinger.com', port 465 ('ssl') or 587 ('tls').
        // If darsenne.co.in uses Google Workspace, Microsoft 365, or Zoho Mail, use that provider's settings.
        'host' => 'smtp.hostinger.com',
        'port' => 465,
        'encryption' => 'ssl', // 'ssl' (implicit TLS on 465) or 'tls' (STARTTLS on 587)
        'username' => 'noreply@darsenne.co.in',
        'password' => 'CHANGE_ME_MAILBOX_PASSWORD',
        // Must be the authorized sending mailbox on the configured SMTP account.
        'from_email' => 'noreply@darsenne.co.in',
        'from_name' => 'Darsenne Website',
        'timeout' => 15,
        // Used only when transport === 'file' in local verification.
        'file_sink_dir' => __DIR__ . '/../storage/mail-outbox',
    ],

    // Separately configurable routing for each inquiry path.
    // Leave 'to' as '' (empty string) to display an honest unavailable state for that form
    // instead of accepting inquiries without a monitored recipient.
    'routing' => [
        'project' => [
            'to' => 'hello@darsenne.co.in',
            'subject_prefix' => '[Darsenne Project Inquiry]',
        ],
        'partnership' => [
            'to' => 'partnerships@darsenne.co.in',
            'subject_prefix' => '[Darsenne Partnership]',
        ],
        'recruiting' => [
            // Confirmed hiring contact for recruiting questions.
            'to' => 'ananya@darsenne.co.in',
            'subject_prefix' => '[Darsenne Recruiting Question]',
        ],
        'privacy' => [
            'to' => 'privacy@darsenne.co.in',
            'subject_prefix' => '[Darsenne Privacy Request]',
        ],
        'support' => [
            // Leave empty if existing clients should exclusively use their agreed project channel.
            'to' => '',
            'subject_prefix' => '[Darsenne Client Support]',
        ],
    ],
];
