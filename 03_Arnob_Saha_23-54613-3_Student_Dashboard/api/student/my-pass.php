<?php
/**
 * JSON API Endpoint: api/student/my-pass.php (JSON & API for student/my-pass.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/MyPassModel.php';

$user    = require_role('student', true);
$pdo     = db();
$student = getStudentForPass($pdo, (int)$user['id'], $user);
$pass    = getLatestStudentPass($pdo, $student);

json_response([
    'success' => true,
    'hasPass' => $pass !== null,
    'data'    => $pass,
]);
