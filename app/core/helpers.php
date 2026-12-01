<?php
/** Small helper functions used by views and controllers. */

function config(string $key, $default = null)
{
    static $config = null;
    if ($config === null) {
        $config = require BASE_PATH . '/config/config.php';
    }
    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape text for safe output in HTML (prevents XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build a URL such as index.php?route=employees&page=2 */
function url(string $route = '', array $params = []): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $query = $route !== '' ? ['route' => $route] + $params : $params;
    $query = array_filter($query, fn($v) => $v !== '' && $v !== null);
    return $base . '/index.php' . ($query ? '?' . http_build_query($query) : '');
}

function asset(string $path): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return $base . '/' . ltrim($path, '/');
}

/** Value the user typed earlier (used to refill forms after an error). */
function old(array $data, string $key, $default = ''): string
{
    return e($data[$key] ?? $default);
}

function log_error(string $message): void
{
    $file = BASE_PATH . '/storage/logs/app.log';
    @error_log('[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL, 3, $file);
}

/** String length that works with or without the mbstring extension. */
function str_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}
