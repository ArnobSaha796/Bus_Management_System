<?php
/**
 * Controller: Student LiveTrackingController (MVC — Controller Layer for student/live-tracking.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/LiveTrackingModel.php';

$user = require_role('student');
$pdo = db();

$payload     = getLiveTrackingPayload($pdo, (int)$user['id'], $user, clean_input($_GET['bus'] ?? ''));
$student     = $payload['student'];
$buses       = $payload['buses'];
$selectedBus = $payload['selectedBus'];
$driver      = $payload['driver'];
$schedule    = $payload['schedule'];
$routeStops  = $payload['routeStops'];
$activeIndex = $payload['activeIndex'];

require __DIR__ . '/../../views/student/live-tracking.view.php';
