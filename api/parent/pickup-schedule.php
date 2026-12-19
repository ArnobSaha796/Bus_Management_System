<?php
/**
 * JSON API Endpoint: api/parent/pickup-schedule.php (JSON & API for parent/pickup-schedule.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/PickupScheduleModel.php';

$user = require_role('parent', true);
$data = getParentPickupScheduleCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
