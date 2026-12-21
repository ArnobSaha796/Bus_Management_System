<?php
/**
 * Entry Point — Md. Tahmidur Rahman Khan (23-54334-3, Group Leader)
 * Login, Registration, Logout & Admin Dashboard Part 1 (Operations & Approvals)
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

try_auto_login_from_cookie(db());

if (!empty($_SESSION['user']['role'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        redirect('admin/index.php');
    }
    if (
        $_SESSION['user']['role'] === 'student'
        && is_file(dirname(__DIR__) . '/03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php')
    ) {
        redirect('../03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php');
    }
    if (
        $_SESSION['user']['role'] === 'parent'
        && is_file(dirname(__DIR__) . '/04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php')
    ) {
        redirect('../04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php');
    }
}

redirect('login/login.php');
