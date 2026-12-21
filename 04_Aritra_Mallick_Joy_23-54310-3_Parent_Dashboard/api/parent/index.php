<?php
/**
 * JSON API Endpoint: api/parent/index.php (JSON & API for parent/index.html)
 * Returns the complete live Parent Portal monitoring dataset in JSON format.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/DashboardModel.php';

$user = require_role('parent', true);
$data = getParentDashboardData(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
