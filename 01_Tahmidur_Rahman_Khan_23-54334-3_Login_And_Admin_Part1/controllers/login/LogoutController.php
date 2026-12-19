<?php
/**
 * Controller: LogoutController (Session & Cookie Sign-Out Handler)
 * Clears PHP $_SESSION, destroys session cookie, and revokes Remember-Me cookie in MySQL.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

$role = $_SESSION['user']['role'] ?? ($_COOKIE['bms_last_role'] ?? 'student');
$userId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;

clear_remember_me_cookie(db(), $userId);

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

redirect('login.php?role=' . urlencode($role) . '&logged_out=1');
