<?php
/**
 * Controller: Parent TransportOfficeController (MVC — Controller Layer for parent/transport-office.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/TransportOfficeModel.php';

$user      = require_role('parent');
$data      = getParentTransportOfficeCard(db(), $user);
$bus       = $data['bus'];
$driver    = $data['driver'];
$route     = $data['route'];
$stops     = $data['stops'];
$routeCode = $route['route_code'] ?: 'RT-04';

require __DIR__ . '/../../views/parent/transport-office.view.php';
