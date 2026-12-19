<?php
/**
 * Controller: Parent PickupScheduleController (MVC — Controller Layer for parent/pickup-schedule.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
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
