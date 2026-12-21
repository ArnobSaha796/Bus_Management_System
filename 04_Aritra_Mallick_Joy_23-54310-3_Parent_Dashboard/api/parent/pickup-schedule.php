<?php
/**
 * JSON API Endpoint: api/parent/pickup-schedule.php (JSON & API for parent/pickup-schedule.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/PickupScheduleModel.php';

$user = require_role('parent', true);
$data = getParentPickupScheduleCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
