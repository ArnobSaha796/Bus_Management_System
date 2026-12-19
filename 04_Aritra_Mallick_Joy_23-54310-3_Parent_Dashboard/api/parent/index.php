<?php
/**
 * JSON API Endpoint: api/parent/index.php (JSON & API for parent/index.html)
 * Returns the complete live Parent Portal monitoring dataset in JSON format.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/DashboardModel.php';

$user = require_role('parent', true);
$data = getParentDashboardData(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
