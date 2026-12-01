<?php
/**
 * Simple Environment Loader
 * Loads variables from .env file into constants and $_ENV
 */

if (!defined('EXECUTION_ALLOWED')) exit('Direct access not allowed.');

function loadEnv($path) {
    // Ensure container/process environment variables are promoted to constants even without .env
    $app_keys = [
        'DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS',
        'LIVE_DB_HOST', 'LIVE_DB_NAME', 'LIVE_DB_USER', 'LIVE_DB_PASS',
        'CLOUDINARY_CLOUD_NAME', 'CLOUDINARY_API_KEY', 'CLOUDINARY_API_SECRET',
        'RECAPTCHA_SECRET', 'OTP_SECRET_KEY',
    ];
    foreach ($app_keys as $key) {
        $existing = getenv($key);
        if ($existing !== false) {
            if (!defined($key)) {
                define($key, $existing);
            }
            $_ENV[$key] = $existing;
        }
    }

    if (!file_exists($path) || !is_readable($path)) {
        return false;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) return false;

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0 || strpos($line, '=') === false) continue;

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        // Strip surrounding quotes
        if (preg_match('/^"(.*)"$/', $value, $matches) || preg_match("/^'(.*)'$/", $value, $matches)) {
            $value = $matches[1];
        }

        // Preserve already-set process environment variables (e.g. Docker/container overrides)
        $existing = getenv($name);
        if ($existing !== false) {
            if (!defined($name)) {
                define($name, $existing);
            }
            $_ENV[$name] = $existing;
            continue;
        }

        if (!defined($name)) {
            define($name, $value);
        }
        $_ENV[$name] = $value;
        if (function_exists('putenv')) {
            @putenv("$name=$value");
        }
    }
    return true;
}

// Use a more reliable absolute path calculation
$env_path = dirname(dirname(__FILE__)) . '/.env';
loadEnv($env_path);
?>
