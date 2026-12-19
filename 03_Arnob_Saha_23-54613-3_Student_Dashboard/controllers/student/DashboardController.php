<?php
/**
 * Controller: Student DashboardController (MVC — Controller Layer for student/index.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/DashboardModel.php';

$user = require_role('student');
$pdo = db();

$student = getLoggedStudentRecord($pdo, $user);
$summary = getStudentDashboardSummary($pdo, $student);
extract($summary);

require __DIR__ . '/../../views/student/index.view.php';
