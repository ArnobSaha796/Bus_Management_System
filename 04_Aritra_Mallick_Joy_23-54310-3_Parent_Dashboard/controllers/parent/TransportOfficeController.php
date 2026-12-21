<?php
/**
 * Controller: Parent TransportOfficeController (MVC — Controller Layer for parent/transport-office.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/TransportOfficeModel.php';

$user      = require_role('parent');
$data      = getParentTransportOfficeCard(db(), $user);
$bus       = $data['bus'];
$driver    = $data['driver'];
$route     = $data['route'];
$stops     = $data['stops'];
$routeCode = $route['route_code'] ?: 'RT-04';

require __DIR__ . '/../../views/parent/transport-office.view.php';
