<?php
/**
 * config.php
 * Central configuration file. Edit the constants below for your hosting environment.
 * Keep this file OUTSIDE web-accessible root if possible, or protect via .htaccess.
 */

// ---------------------------------------------------------
// Error reporting (turn display_errors OFF in production)
// ---------------------------------------------------------
error_reporting(E_ALL);
ini_set('display_errors', '0'); // set to '1' only while debugging locally
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../../logs/php-error.log');

// ---------------------------------------------------------
// Database credentials
// ---------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'u784288082_akashjain');
define('DB_USER', 'u784288082_akashjain');
define('DB_PASS', 'xc>B*tL?7');
define('DB_CHARSET', 'utf8mb4');

// ---------------------------------------------------------
// Site paths & URLs (update for your live domain)
// ---------------------------------------------------------
define('ADMIN_ROOT', dirname(__DIR__));           // .../admin
define('SITE_ROOT', dirname(ADMIN_ROOT));         // .../site (one level above admin)

// SITE_URL is detected automatically from the current request, so images and links
// work whether you open the site as localhost, 127.0.0.1, another port, a sub-folder
// or a live domain. Set $SITE_URL_OVERRIDE to force a fixed URL (must end with '/').
$SITE_URL_OVERRIDE = '';
if ($SITE_URL_OVERRIDE !== '') {
    define('SITE_URL', $SITE_URL_OVERRIDE);
} else {
    $__https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    $__host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $__doc   = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $__site  = realpath(SITE_ROOT);
    $__base  = '/';
    if ($__doc && $__site) {
        $__doc  = rtrim(str_replace('\\', '/', $__doc), '/');
        $__site = rtrim(str_replace('\\', '/', $__site), '/');
        if (stripos($__site, $__doc) === 0) {
            $__base = substr($__site, strlen($__doc)) . '/';
            if ($__base[0] !== '/') { $__base = '/' . $__base; }
        }
    }
    define('SITE_URL', ($__https ? 'https://' : 'http://') . $__host . $__base);
}
define('ADMIN_URL', SITE_URL . 'admin/');
define('UPLOAD_ROOT', SITE_ROOT . '/uplode');     // filesystem path: site/uplode/{gallery,services,blogs,...}
define('UPLOAD_URL', rtrim(SITE_URL, '/') . '/uplode');  // public URL (no trailing slash)

/**
 * Normalise a stored image value to "subfolder/file.ext".
 * New uploads are stored with the folder; older rows may hold just the file name.
 */
function upload_rel(?string $stored, string $subfolder): string
{
    $stored = ltrim((string) $stored, '/');
    if ($stored === '' || strpos($stored, '/') !== false) { return $stored; }
    return $subfolder . '/' . $stored;
}
// NOTE: Update SITE_URL for your actual domain:
// For local: 'http://localhost/site/'
// For production: 'https://yourdomain.com/'

// ---------------------------------------------------------
// Security
// ---------------------------------------------------------
define('SESSION_TIMEOUT_SECONDS', 30 * 60);   // 30 minutes idle timeout (overridable via settings table)
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);
define('OTP_LENGTH', 6);
define('OTP_EXPIRY_MINUTES', 10);
define('OTP_MAX_ATTEMPTS', 5);
define('OTP_RESEND_COOLDOWN_SECONDS', 60);

// Allowed image types for uploads
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);
define('ALLOWED_IMAGE_MIME', ['image/jpeg', 'image/png', 'image/webp']);
define('MAX_UPLOAD_SIZE_BYTES', 5 * 1024 * 1024); // 5 MB

// ---------------------------------------------------------
// Secure session configuration (must run before session_start)
// ---------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,   // true on production HTTPS
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('admin_sess');
    session_start();
}

date_default_timezone_set('Asia/Kolkata');