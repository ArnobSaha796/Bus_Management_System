<?php
/**
 * JSON API Endpoint: api/student/live-tracking.php (JSON & API for student/live-tracking.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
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
