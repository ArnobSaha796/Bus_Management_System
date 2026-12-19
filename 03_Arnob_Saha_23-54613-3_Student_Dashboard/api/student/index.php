<?php
/**
 * JSON API Endpoint: api/student/index.php (JSON & API for student/index.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/DashboardModel.php';

$user    = require_role('student', true);
$pdo     = db();
$student = getLoggedStudentRecord($pdo, $user);
$summary = getStudentDashboardSummary($pdo, $student);

json_response([
    'success' => true,
    'student' => [
        'full_name'    => $student['full_name'],
        'student_id'   => $student['student_id'] ?? '',
        'assigned_bus' => $student['assigned_bus'] ?? '',
        'pickup_point' => $student['pickup_point'] ?? '',
    ],
    'summary' => $summary,
]);
