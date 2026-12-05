<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Darsenne\Database;
use Darsenne\InquiryService;
use Darsenne\Mailer;
use Darsenne\View;

$privateDir = __DIR__;
$publicDir = defined('DARSENNE_PUBLIC_DIR')
    ? DARSENNE_PUBLIC_DIR
    : dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public_html';

$siteConfig = require $privateDir . '/config/site.php';
$careersConfig = require $privateDir . '/config/careers.php';

$configFileEnv = getenv('DARSENNE_CONFIG_FILE');
$configPath = ($configFileEnv !== false && $configFileEnv !== '' && is_file($configFileEnv))
    ? $configFileEnv
    : $privateDir . '/config/config.php';

$hasConfig = is_file($configPath);
$appConfigFile = $hasConfig ? (require $configPath) : [];

$appConfig = array_merge([
    'env' => 'production',
    'canonical_origin' => $siteConfig['brand']['canonical_origin'],
    'enforce_https' => true,
    'enforce_canonical_host' => true,
    'debug' => false,
    'staging_basic_auth' => null,
], $appConfigFile['app'] ?? []);

$dbConfig = array_merge([
    'driver' => 'mysql',
    'host' => 'localhost',
    'port' => 3306,
    'name' => '',
    'user' => '',
    'pass' => '',
    'charset' => 'utf8mb4',
], $appConfigFile['db'] ?? []);

$smtpConfig = array_merge([
    'transport' => 'smtp',
    'host' => 'smtp.hostinger.com',
    'port' => 465,
    'encryption' => 'ssl',
    'username' => '',
    'password' => '',
    'from_email' => '',
    'from_name' => 'Darsenne Website',
    'timeout' => 15,
], $appConfigFile['smtp'] ?? []);

$routingConfig = $appConfigFile['routing'] ?? [
    'project' => ['to' => '', 'subject_prefix' => '[Darsenne Project Inquiry]'],
    'partnership' => ['to' => '', 'subject_prefix' => '[Darsenne Partnership]'],
    'recruiting' => ['to' => $careersConfig['hiring_contact']['email'], 'subject_prefix' => '[Darsenne Recruiting Question]'],
    'privacy' => ['to' => '', 'subject_prefix' => '[Darsenne Privacy Request]'],
    'support' => ['to' => '', 'subject_prefix' => '[Darsenne Client Support]'],
];

// Safe error handling
$isDebug = !empty($appConfig['debug']);
ini_set('display_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));

// HTTPS & canonical host enforcement in production (skip localhost/loopback/CLI)
if (PHP_SAPI !== 'cli') {
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $hostWithoutPort = preg_replace('/:\d+$/', '', $host) ?? '';
    $isLocalHost = in_array($hostWithoutPort, ['localhost', '127.0.0.1', '::1', ''], true);

    // Determine effective HTTPS respecting hPanel / Cloudflare reverse proxies
    $httpsHeader = strtolower((string) ($_SERVER['HTTPS'] ?? ''));
    $fwdProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    $cfVisitor = (string) ($_SERVER['HTTP_CF_VISITOR'] ?? '');
    $isHttps = ($httpsHeader !== '' && $httpsHeader !== 'off')
        || $fwdProto === 'https'
        || str_contains($cfVisitor, '"https"');

    if (($appConfig['env'] ?? 'production') === 'production' && !$isLocalHost) {
        $canonicalHost = strtolower((string) parse_url((string) $appConfig['canonical_origin'], PHP_URL_HOST));
        $needsHttps = !empty($appConfig['enforce_https']) && !$isHttps;
        $needsHost = !empty($appConfig['enforce_canonical_host']) && $canonicalHost !== '' && $hostWithoutPort === 'www.' . $canonicalHost;

        if ($needsHttps || $needsHost) {
            $targetHost = $needsHost ? $canonicalHost : $host;
            $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
            header('Location: https://' . $targetHost . $requestUri, true, 301);
            exit;
        }
    }

    // Optional Basic Auth for staging / non-public previews
    $basicAuth = $appConfig['staging_basic_auth'] ?? null;
    if (is_array($basicAuth) && !empty($basicAuth['user']) && !empty($basicAuth['password_hash'])) {
        $providedUser = (string) ($_SERVER['PHP_AUTH_USER'] ?? '');
        $providedPass = (string) ($_SERVER['PHP_AUTH_PW'] ?? '');
        $ok = hash_equals((string) $basicAuth['user'], $providedUser)
            && password_verify($providedPass, (string) $basicAuth['password_hash']);
        if (!$ok) {
            header('WWW-Authenticate: Basic realm="Darsenne Preview"');
            header('HTTP/1.1 401 Unauthorized');
            header('X-Robots-Tag: noindex, nofollow');
            echo 'Authentication required.';
            exit;
        }
    }

    // Security headers
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if (($appConfig['env'] ?? 'production') !== 'production') {
        header('X-Robots-Tag: noindex, nofollow');
    }

    // Start session for CSRF, idempotency, and abuse cooldown
    if (session_status() === PHP_SESSION_NONE) {
        session_name('darsenne_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        @session_start();
    }
}

$database = new Database($dbConfig);
$mailer = new Mailer($smtpConfig);
$inquiryService = new InquiryService($database, $mailer, $routingConfig, $siteConfig);

$view = new View(
    $privateDir . '/templates',
    $publicDir,
    [
        'site' => $siteConfig,
        'careers' => $careersConfig,
        'appConfig' => $appConfig,
    ]
);

return [
    'privateDir' => $privateDir,
    'publicDir' => $publicDir,
    'siteConfig' => $siteConfig,
    'careersConfig' => $careersConfig,
    'appConfig' => $appConfig,
    'database' => $database,
    'mailer' => $mailer,
    'inquiryService' => $inquiryService,
    'view' => $view,
];
