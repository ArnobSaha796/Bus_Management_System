<?php
/**
 * Controller: LoginController (Shared Auth Entrypoint for Standalone Module Execution)
 * Configured for: Md. Shahriar Kabir Seium (23-55092-3) — Admin Dashboard Part 2 — Fleet & Scheduling
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/login/LoginModel.php';

$pdo = db();
$expectedRole = 'admin';

// Auto-redirect ONLY when the active session matches this folder's role
if (!isset($_GET['logged_out'])) {
    try_auto_login_from_cookie($pdo);
    if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === $expectedRole) {
        redirect('../admin/index.php');
    }
}

$role = $_POST['role'] ?? $expectedRole;
if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
    $role = $expectedRole;
}

$error = '';
$notice = '';
if (isset($_GET['logged_out'])) {
    $notice = 'You have been signed out safely.';
} elseif (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] !== $expectedRole) {
    $notice = 'Currently signed in as ' . $_SESSION['user']['name'] . ' (' . ucfirst($_SESSION['user']['role']) . '). Sign in as Administrator below to open Admin Dashboard Part 2 — Fleet & Scheduling.';
}

$cookieRole = $_COOKIE['bms_last_role'] ?? '';
$cookieId = ($cookieRole === $expectedRole) ? ($_COOKIE['bms_last_id'] ?? '') : '';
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
