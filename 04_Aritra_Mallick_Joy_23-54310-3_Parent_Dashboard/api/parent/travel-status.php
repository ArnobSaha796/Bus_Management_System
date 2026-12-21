<?php
/**
 * JSON API Endpoint: api/parent/travel-status.php (JSON & API for parent/travel-status.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/TravelStatusModel.php';

$user = require_role('parent', true);
$data = getParentTravelStatusCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
