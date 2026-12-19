<?php
/**
 * JSON API Endpoint: api/parent/transport-office.php (JSON & API for parent/transport-office.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/TransportOfficeModel.php';

$user = require_role('parent', true);
$data = getParentTransportOfficeCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
