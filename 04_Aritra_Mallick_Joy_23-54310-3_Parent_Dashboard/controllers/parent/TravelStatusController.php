<?php
/**
 * Controller: Parent TravelStatusController (MVC — Controller Layer for parent/travel-status.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/TravelStatusModel.php';

$user       = require_role('parent');
$data       = getParentTravelStatusCard(db(), $user);
$student    = $data['student'];
$bus        = $data['bus'];
$driver     = $data['driver'];
$pass       = $data['pass'];
$bookings   = $data['bookings'];
$seatShort  = strtok((string)($student['seat_label'] ?: 'B-04'), ' ');
$passActive = $pass && $pass['status'] === 'Approved';

require __DIR__ . '/../../views/parent/travel-status.view.php';
