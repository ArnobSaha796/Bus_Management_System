<?php
/**
 * JSON API Endpoint: api/parent/assigned-bus.php (JSON & API for parent/assigned-bus.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/AssignedBusModel.php';

$user = require_role('parent', true);
$data = getParentAssignedBusCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
