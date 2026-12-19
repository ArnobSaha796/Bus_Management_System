<?php
/**
 * Controller: RegisterController (MVC — Controller Layer for register.html)
 * Validates Student, Parent, and Administrator registrations in PHP and renders View.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/login/RegisterModel.php';

$pdo = db();

$role = $_POST['reg_role'] ?? ($_GET['role'] ?? 'student');
if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
    $role = 'student';
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $result = processRegistrationRequest($pdo, $_POST);
    $role = $result['role'] ?? $role;
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

require __DIR__ . '/../../views/login/register.view.php';
