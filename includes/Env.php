<?php
/**
 * ASENA Enterprise - Environment & Configuration Loader
 */

class Env {
    private static bool $loaded = false;

    public static function load(): void {
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;

        $searchPaths = [
            __DIR__ . '/../.env',
            __DIR__ . '/../../.env',
            __DIR__ . '/.env',
            dirname(__DIR__, 2) . '/.env'
        ];

        $envFile = null;
        foreach ($searchPaths as $p) {
            if (file_exists($p) && is_readable($p)) {
                $envFile = $p;
                break;
            }
        }

        // If no .env exists, copy from .env.example
        if (!$envFile && file_exists(__DIR__ . '/../.env.example')) {
            @copy(__DIR__ . '/../.env.example', __DIR__ . '/../.env');
            if (file_exists(__DIR__ . '/../.env')) {
                $envFile = __DIR__ . '/../.env';
            }
        }

        // Detect pre-injected cloud/container DB environment variables (e.g. Chabokan PaaS)
        $hasContainerDb = !empty(getenv('DB_DATABASE')) && !empty(getenv('DB_HOST'));

        if ($envFile) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$key, $val] = explode('=', $line, 2);
                    $key = trim($key);
                    $val = trim($val, " \t\n\r\0\x0B\"'");

                    // Do not let local .env placeholders overwrite cloud/container DB credentials
                    if ($hasContainerDb && in_array($key, ['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'], true)) {
                        $existing = getenv($key);
                        if ($existing !== false && $existing !== '') {
                            continue;
                        }
                        if (in_array($val, ['127.0.0.1', 'localhost', 'asena_premium', 'root', ''], true)) {
                            continue;
                        }
                    }

                    putenv("{$key}={$val}");
                    $_ENV[$key] = $val;
                    $_SERVER[$key] = $val;
                }
            }
        }

        // Filter dummy placeholders from .env.example and support container DB_* aliases
        $envHost = self::get('DB_HOST');
        $envPort = (string)self::get('DB_PORT', '');
        $envName = self::get('DB_NAME') ?: self::get('DB_DATABASE');
        $envUser = self::get('DB_USER') ?: self::get('DB_USERNAME');
        $rawPass = $_ENV['DB_PASS'] ?? $_SERVER['DB_PASS'] ?? getenv('DB_PASS');
        if ($rawPass === false || $rawPass === null || $rawPass === '') {
            $altPass = $_ENV['DB_PASSWORD'] ?? $_SERVER['DB_PASSWORD'] ?? getenv('DB_PASSWORD');
            if ($altPass !== false && $altPass !== null && $altPass !== '') {
                $rawPass = $altPass;
            }
        }
        $envPass = ($rawPass === false || $rawPass === null) ? false : (string)$rawPass;

        if ($envPass === 'your_db_password_here' || $envPass === 'your_password') $envPass = false;
        if ($envUser === 'your_username') $envUser = false;
        if ($envName === 'your_db_name_here') $envName = false;

        // Define DB constants from .env / environment if not yet defined
        if (!defined('DB_HOST')) {
            define('DB_HOST', $envHost ?: 'localhost');
        }
        if (!defined('DB_PORT')) {
            define('DB_PORT', $envPort);
        }
        if (!defined('DB_NAME')) {
            define('DB_NAME', $envName ?: 'asencomp_asena_db');
        }
        if (!defined('DB_USER')) {
            define('DB_USER', $envUser ?: 'asencomp_admin');
        }
        if (!defined('DB_PASS')) {
            define('DB_PASS', $envPass !== false ? $envPass : 'X3~YN,HY9M:j%jx');
        }
    }

    public static function get(string $key, $default = null) {
        self::load();
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($val === false || $val === '' || $val === null) {
            return $default;
        }
        return $val;
    }
}

// Auto-load on include
Env::load();
