<?php
/**
 * Controller: LoginController (MVC — Controller Layer for login.html)
 * Owner: Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/login/LoginModel.php';

$pdo = db();

// Auto-restore session if user has an active "Remember Me" Cookie (unless signed out or switching accounts)
if (!isset($_GET['logged_out']) && !isset($_GET['signed_in']) && !isset($_GET['switch'])) {
    try_auto_login_from_cookie($pdo);
    if (!empty($_SESSION['user']['role'])) {
        $requestedRole = $_GET['role'] ?? null;
        if ($requestedRole === null || $requestedRole === $_SESSION['user']['role']) {
            $target = resolvePostLoginRedirect($_SESSION['user']['role']);
            if (!str_starts_with($target, 'login.php')) {
                redirect($target);
            }
        }
    }
}

$cookieRole = $_COOKIE['bms_last_role'] ?? 'student';
$role = $_POST['role'] ?? ($_GET['role'] ?? $cookieRole);
if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
    $role = 'student';
}

$error = '';
$notice = '';
if (isset($_GET['logged_out'])) {
    $notice = 'You have been signed out safely.';
} elseif (isset($_GET['signed_in']) && !empty($_SESSION['user'])) {
    $u = $_SESSION['user'];
    $notice = 'Signed in successfully as ' . $u['name'] . ' (' . ucfirst($u['role']) . '). Session & Remember-Me cookie are active. (Student/Parent dashboards live in their respective teammate folders.)';
} elseif (isset($_GET['registered'])) {
    $regId = clean_input($_GET['id'] ?? '');
    $notice = $role === 'student'
        ? 'Registration submitted for ' . $regId . '. Once approved by an Administrator, you can sign in here.'
        : 'Registration complete for ' . $regId . '. Enter your password to sign in.';
} elseif (!empty($_SESSION['user']['role']) && isset($_GET['role']) && $_GET['role'] !== $_SESSION['user']['role']) {
    $notice = 'Currently signed in as ' . $_SESSION['user']['name'] . ' (' . ucfirst($_SESSION['user']['role']) . '). Sign in below to switch accounts.';
}

$cookieId = (($_COOKIE['bms_last_role'] ?? '') === $role) ? ($_COOKIE['bms_last_id'] ?? '') : '';
$identifier = clean_input($_POST['identifier'] ?? ($_GET['id'] ?? $cookieId));
$linkedStudentId = clean_input($_POST['linkedStudentId'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $result = authenticateLoginRequest($pdo, $_POST);
    if ($result['success']) {
        redirect($result['redirect']);
    }
    $error = $result['message'];
}

require __DIR__ . '/../../views/login/login.view.php';
