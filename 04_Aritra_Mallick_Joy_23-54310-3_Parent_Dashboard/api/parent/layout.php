<?php
/**
 * JSON API Endpoint: api/parent/layout.php (JSON & API for parent/layout.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/LayoutModel.php';

$user = require_role('parent', true);
$data = getParentLayoutData(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
