<?php
/**
 * Controller: Parent DashboardController (MVC — Controller Layer for parent/index.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/DashboardModel.php';

$user = require_role('parent');
$data = getParentDashboardData(db(), $user);

$parent        = $data['parent'];
$student       = $data['student'];
$bus           = $data['bus'];
$driver        = $data['driver'];
$schedule      = $data['schedule'];
$route         = $data['route'];
$stops         = $data['stops'];
$pass          = $data['pass'];
$bookings      = $data['bookings'];
$notifications = $data['notifications'];
$unreadCount   = $data['unreadCount'];

$depFormatted = date('h:i A', strtotime($schedule['departure_time'] ?: '06:00:00'));
$seatShort    = strtok((string)($student['seat_label'] ?: 'B-04'), ' ');
$routeCode    = $route['route_code'] ?: 'RT-04';
$passActive   = $pass && $pass['status'] === 'Approved';

require __DIR__ . '/../../views/parent/index.view.php';
