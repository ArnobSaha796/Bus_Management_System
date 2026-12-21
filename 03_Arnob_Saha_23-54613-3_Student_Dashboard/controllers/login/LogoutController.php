<?php
/**
 * Controller: LogoutController (Session & Cookie Sign-Out Handler)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';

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

$loginTarget = is_file(dirname(__DIR__, 3) . '/01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php')
    ? '../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php?role=student&logged_out=1'
    : 'login.php?role=student&logged_out=1';
redirect($loginTarget);
