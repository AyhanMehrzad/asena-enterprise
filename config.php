<?php
/**
 * ASENA Enterprise - Master Configuration
 * Auto-detects Localhost (XAMPP) vs Production Hosting (cPanel)
 * Fully compliant with open_basedir restrictions.
 */

$is_local = false;
if (DIRECTORY_SEPARATOR === '\\') {
    // Running on Windows local development (XAMPP)
    $is_local = true;
} elseif (isset($_SERVER['HTTP_HOST'])) {
    $host = $_SERVER['HTTP_HOST'];
    if (strpos($host, 'localhost') !== false || 
        strpos($host, '127.0.0.1') !== false || 
        strpos($host, '192.168.') !== false || 
        strpos($host, '10.') === 0 || 
        strpos($host, '.local') !== false) {
        $is_local = true;
    }
} elseif (php_sapi_name() === 'cli') {
    if (file_exists('/opt/lampp') && !file_exists('/home/asencomp')) {
        $is_local = true;
    }
}

// If executing inside cPanel /home/ structure, force production mode without checking external paths
if (strpos(__DIR__, '/home/') !== false || (isset($_SERVER['DOCUMENT_ROOT']) && strpos($_SERVER['DOCUMENT_ROOT'], '/home/') !== false)) {
    $is_local = false;
}

if (file_exists(__DIR__ . '/includes/Env.php')) {
    require_once __DIR__ . '/includes/Env.php';
    Env::load();
}

if ($is_local) {
    // Local Development (XAMPP)
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_PORT')) define('DB_PORT', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'asena_premium');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
} else {
    // Production Hosting (cPanel fallback when not provided by .env / container env)
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_PORT')) define('DB_PORT', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'asencomp_asena_db');
    if (!defined('DB_USER')) define('DB_USER', 'asencomp_admin');
    if (!defined('DB_PASS')) define('DB_PASS', 'X3~YN,HY9M:j%jx');
}

if (!defined('SITE_URL')) {
    define('SITE_URL', '');
}

// Guarantee full enterprise ecosystem capabilities if not overridden
if (!getenv('ASENA_TIER') && empty($_ENV['ASENA_TIER'])) {
    putenv('ASENA_TIER=enterprise');
    $_ENV['ASENA_TIER'] = 'enterprise';
}

// Auto-archive legacy standalone demo directory 'pharmacy' if still lingering on webroot
$legacyPharma = __DIR__ . '/pharmacy';
if (is_dir($legacyPharma) && !is_link($legacyPharma)) {
    $targetArchive = __DIR__ . '/.legacy_pharmacy_archived_' . date('YmdHis');
    if (!@rename($legacyPharma, $targetArchive)) {
        if (file_exists($legacyPharma . '/index.php')) {
            @unlink($legacyPharma . '/index.php');
        }
    }
}
?>
