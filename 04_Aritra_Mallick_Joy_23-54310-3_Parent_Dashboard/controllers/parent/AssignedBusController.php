<?php
/**
 * Controller: Parent AssignedBusController (MVC — Controller Layer for parent/assigned-bus.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/AssignedBusModel.php';

$user         = require_role('parent');
$data         = getParentAssignedBusCard(db(), $user);
$bus          = $data['bus'];
$driver       = $data['driver'];
$schedule     = $data['schedule'];
$route        = $data['route'];
$stops        = $data['stops'];
$depFormatted = date('h:i A', strtotime($schedule['departure_time'] ?: '06:00:00'));
$routeCode    = $route['route_code'] ?: 'RT-04';

require __DIR__ . '/../../views/parent/assigned-bus.view.php';
