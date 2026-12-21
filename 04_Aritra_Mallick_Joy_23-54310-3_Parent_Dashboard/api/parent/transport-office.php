<?php
/**
 * JSON API Endpoint: api/parent/transport-office.php (JSON & API for parent/transport-office.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/TransportOfficeModel.php';

$user = require_role('parent', true);
$data = getParentTransportOfficeCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
