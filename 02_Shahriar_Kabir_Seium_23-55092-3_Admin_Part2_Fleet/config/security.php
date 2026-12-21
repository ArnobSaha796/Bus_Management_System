<?php
/**
 * Basic Web Security Helpers (CSC 3215 Web Technologies)
 * Covers: XSS Escaping, Input Sanitization, CSRF Token Verification,
 * Security HTTP Headers, and Safe JSON API Responses.
 */

// Compatibility polyfills in case an older XAMPP (PHP 7.4) is used
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) === 0;
    }
}
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

function send_security_headers(): void
{
    if (!headers_sent()) {
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

/**
 * XSS Protection: Escapes any dynamic text before printing into HTML.
 */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Input Sanitization: Trims whitespace and strips HTML/script tags.
 */
function clean_input($value): string
{
    return trim(strip_tags((string)($value ?? '')));
}

/**
 * CSRF Protection: Generates or returns the active session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * CSRF Protection: Verifies token on POST / AJAX requests.
 */
function verify_csrf(bool $isApi = false): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $requestData = read_json_input();
    $submittedToken = $_POST['csrf_token']
        ?? ($requestData['csrf_token'] ?? '')
        ?: ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if ($sessionToken === '' || $submittedToken === '' || !hash_equals($sessionToken, (string)$submittedToken)) {
        if ($isApi) {
            json_response(['success' => false, 'message' => 'Invalid or expired CSRF security token. Please refresh the page.'], 403);
        }
        http_response_code(403);
        die('403 Forbidden: Invalid CSRF security token. Please go back and refresh the page.');
    }
}

/**
 * Reads JSON request body (for fetch/AJAX calls) and caches it.
 */
function read_json_input(): array
{
    static $parsed = null;
    if ($parsed !== null) {
        return $parsed;
    }
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode((string)$raw, true);
        $parsed = is_array($decoded) ? $decoded : [];
    } else {
        $parsed = [];
    }
    return $parsed;
}

/**
 * Helper to read an input field from either standard $_POST or AJAX JSON body.
 */
function input_value(string $key, string $default = ''): string
{
    $json = read_json_input();
    if (isset($_POST[$key])) {
        return clean_input($_POST[$key]);
    }
    if (isset($json[$key])) {
        return clean_input($json[$key]);
    }
    return $default;
}

/**
 * Outputs a standardized JSON API response and stops execution.
 */
function json_response(array $payload, int $statusCode = 200): void
{
    send_security_headers();
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
