<?php
/**
 * Controller: Student DashboardController (MVC — Controller Layer for student/index.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/student/DashboardModel.php';

$user = require_role('student');
$pdo = db();

$student = getLoggedStudentRecord($pdo, $user);
$summary = getStudentDashboardSummary($pdo, $student);
extract($summary);

require __DIR__ . '/../../views/student/index.view.php';
