<?php
/**
 * Controller: Parent PickupScheduleController (MVC — Controller Layer for parent/pickup-schedule.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/PickupScheduleModel.php';

$user         = require_role('parent');
$data         = getParentPickupScheduleCard(db(), $user);
$student      = $data['student'];
$schedule     = $data['schedule'];
$route        = $data['route'];
$depFormatted = date('h:i A', strtotime($schedule['departure_time'] ?: '06:00:00'));
$seatShort    = strtok((string)($student['seat_label'] ?: 'B-04'), ' ');
$routeCode    = $route['route_code'] ?: 'RT-04';

require __DIR__ . '/../../views/parent/pickup-schedule.view.php';
