<?php
/**
 * Entry Point — Redirects authenticated student to dashboard, or to Sign In.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

try_auto_login_from_cookie(db());

if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'student') {
    redirect('student/index.php');
}

redirect('login/login.php?role=student');
