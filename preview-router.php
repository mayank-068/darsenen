<?php
declare(strict_types=1);

/**
 * Local Preview Router for PHP's built-in development server.
 * Mirrors Hostinger `.htaccess` clean routing and real HTTP 404s.
 *
 * Usage:
 *   php -S 127.0.0.1:8080 -t public_html preview-router.php
 */

$uriPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);

// Auto-select local preview config when private/config/config.php is not yet created
if (getenv('DARSENNE_CONFIG_FILE') === false) {
    $localPreviewCfg = __DIR__ . '/private/config/config.local.php';
    if (is_file($localPreviewCfg)) {
        putenv('DARSENNE_CONFIG_FILE=' . $localPreviewCfg);
    }
}

// Serve static assets directly when present (excluding PHP files and directory listings)
if ($uriPath !== '/' && $uriPath !== '/robots.txt' && $uriPath !== '/sitemap.xml') {
    $candidate = __DIR__ . '/public_html' . str_replace('/', DIRECTORY_SEPARATOR, $uriPath);
    if (is_file($candidate) && pathinfo($candidate, PATHINFO_EXTENSION) !== 'php') {
        return false;
    }
}

require __DIR__ . '/public_html/index.php';
