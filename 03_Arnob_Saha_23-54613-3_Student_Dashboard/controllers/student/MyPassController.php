<?php
/**
 * Controller: Student MyPassController (MVC — Controller Layer for student/my-pass.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/MyPassModel.php';

$user = require_role('student');
$pdo = db();

$student = getStudentForPass($pdo, (int)$user['id'], $user);
$pass    = getLatestStudentPass($pdo, $student);
$flash   = flash_get();

$headerBg    = '#198754';
$headerLabel = 'Active Pass';
if ($pass && $pass['status'] === 'Pending') {
    $headerBg    = '#d97706';
    $headerLabel = 'Pending Admin Approval';
} elseif ($pass && $pass['status'] === 'Declined') {
    $headerBg    = '#dc3545';
    $headerLabel = 'Pass Declined';
}

require __DIR__ . '/../../views/student/my-pass.view.php';
