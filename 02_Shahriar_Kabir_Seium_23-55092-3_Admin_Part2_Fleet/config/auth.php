<?php
/**
 * Authentication, Session & Cookie Management (CSC 3215 Web Technologies)
 * Implements:
 *  - Secure PHP $_SESSION authentication & role-based access control (RBAC)
 *  - Secure HttpOnly "Remember Me" $_COOKIE token persisted in MySQL
 *  - User preference $_COOKIE ('bms_last_role' & 'bms_last_id')
 *  - Flash notifications across redirects
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/validator.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

send_security_headers();

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Stores user session array after successful password verification.
 */
function login_user_session(array $userRow): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'                => (int)$userRow['id'],
        'role'              => $userRow['role'],
        'name'              => $userRow['full_name'],
        'email'             => $userRow['email'],
        'phone'             => $userRow['phone'],
        'student_id'        => $userRow['student_id'] ?? null,
        'staff_id'          => $userRow['staff_id'] ?? null,
        'linked_student_id' => $userRow['linked_student_id'] ?? null,
    ];
}

/**
 * Sets "Remember Me" HttpOnly Cookie + convenience role/identifier cookies.
 */
function set_remember_me_cookie(PDO $pdo, int $userId, string $role, string $identifier, bool $remember): void
{
    // Save last selected role & login identifier in cookies for 30 days
    $thirtyDays = time() + (30 * 24 * 60 * 60);
    setcookie('bms_last_role', $role, [
        'expires'  => $thirtyDays,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    setcookie('bms_last_id', $identifier, [
        'expires'  => $thirtyDays,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if ($remember) {
        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $stmt = $pdo->prepare('UPDATE users SET remember_token_hash = ? WHERE id = ?');
        $stmt->execute([$tokenHash, $userId]);

        setcookie('bms_remember', $userId . ':' . $rawToken, [
            'expires'  => time() + (7 * 24 * 60 * 60), // 7 days
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    } else {
        clear_remember_me_cookie($pdo, $userId);
    }
}

/**
 * Clears the "Remember Me" cookie on Sign Out.
 */
function clear_remember_me_cookie(?PDO $pdo = null, ?int $userId = null): void
{
    if ($pdo && $userId) {
        $stmt = $pdo->prepare('UPDATE users SET remember_token_hash = NULL WHERE id = ?');
        $stmt->execute([$userId]);
    }
    setcookie('bms_remember', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/**
 * Automatically restores $_SESSION['user'] if a valid bms_remember Cookie exists.
 */
function try_auto_login_from_cookie(PDO $pdo): void
{
    if (!empty($_SESSION['user']['id']) || empty($_COOKIE['bms_remember'])) {
        return;
    }

    $parts = explode(':', (string)$_COOKIE['bms_remember'], 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0]) || $parts[1] === '') {
        return;
    }

    $userId = (int)$parts[0];
    $rawToken = $parts[1];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND status = 'Approved' LIMIT 1");
    $stmt->execute([$userId]);
    $userRow = $stmt->fetch();

    if ($userRow && !empty($userRow['remember_token_hash'])) {
        $expectedHash = hash('sha256', $rawToken);
        if (hash_equals($userRow['remember_token_hash'], $expectedHash)) {
            login_user_session($userRow);
        }
    }
}

/**
 * Role-Based Access Control (RBAC) for Web Pages and JSON API Endpoints.
 */
function require_role(string $expectedRole, bool $isApi = false): array
{
    if (function_exists('db')) {
        try_auto_login_from_cookie(db());
    }

    $currentUser = $_SESSION['user'] ?? null;
    if (!$currentUser || ($currentUser['role'] ?? '') !== $expectedRole) {
        if ($isApi) {
            json_response([
                'success' => false,
                'message' => 'Unauthorized access. Please sign in as ' . ucfirst($expectedRole) . '.',
            ], 401);
        }
        $loginTarget = is_file(dirname(__DIR__, 2) . '/01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php')
            ? '../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php?role=' . urlencode($expectedRole)
            : '../login/login.php?role=' . urlencode($expectedRole);
        redirect($loginTarget);
    }

    return $currentUser;
}
