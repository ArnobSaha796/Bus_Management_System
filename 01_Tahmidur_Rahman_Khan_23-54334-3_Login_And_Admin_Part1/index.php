<?php
/**
 * Entry Point — Md. Tahmidur Rahman Khan (23-54334-3, Group Leader)
 * Login, Registration, Logout & Admin Dashboard Part 1 (Operations & Approvals)
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

try_auto_login_from_cookie(db());

if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
    redirect('admin/index.php');
}

redirect('login/login.php');
