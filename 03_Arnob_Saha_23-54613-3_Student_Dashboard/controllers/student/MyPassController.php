<?php
/**
 * Controller: Student MyPassController (MVC — Controller Layer for student/my-pass.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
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
