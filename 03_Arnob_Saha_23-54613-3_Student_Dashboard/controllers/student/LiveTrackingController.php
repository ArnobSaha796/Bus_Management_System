<?php
/**
 * Controller: Student LiveTrackingController (MVC — Controller Layer for student/live-tracking.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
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
