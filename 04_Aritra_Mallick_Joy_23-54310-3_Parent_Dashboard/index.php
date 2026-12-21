<?php
/**
 * Entry Point — Redirects authenticated parent to dashboard, or to Sign In.
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

try_auto_login_from_cookie(db());

if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'parent') {
    redirect('parent/index.php');
}

redirect('login/login.php?role=parent');
