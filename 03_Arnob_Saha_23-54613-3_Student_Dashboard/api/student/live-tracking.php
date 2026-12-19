<?php
/**
 * JSON API Endpoint: api/student/live-tracking.php (JSON & API for student/live-tracking.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/LiveTrackingModel.php';

$user    = require_role('student', true);
$pdo     = db();
$payload = getLiveTrackingPayload($pdo, (int)$user['id'], $user, clean_input($_GET['bus'] ?? ''));

json_response([
    'success'     => true,
    'selectedBus' => $payload['selectedBus'],
    'routeName'   => $payload['schedule']['route_name'] ?? 'AIUB Campus Route',
    'driverName'  => $payload['driver']['full_name'] ?? 'Assigned Duty Driver',
    'driverPhone' => $payload['driver']['phone'] ?? '+880 1711-000000',
    'pickupPoint' => $payload['student']['pickup_point'] ?: 'Kuril',
    'eta'         => $payload['eta'],
    'routeStops'  => $payload['routeStops'],
    'activeIndex' => $payload['activeIndex'],
]);
