<?php
/**
 * Entry Point — AIUB Bus Management System
 * Restores any active Remember-Me session and redirects straight to the
 * logged-in user's dashboard, or directly to the Login page.
 */
require_once __DIR__ . '/01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';

try_auto_login_from_cookie(db());

if (!empty($_SESSION['user']['role'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        redirect('01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/admin/index.php');
    }
    if ($_SESSION['user']['role'] === 'student') {
        redirect('03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php');
    }
    if ($_SESSION['user']['role'] === 'parent') {
        redirect('04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php');
    }
}

redirect('01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php');
