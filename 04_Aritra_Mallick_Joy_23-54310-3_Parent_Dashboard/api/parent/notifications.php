<?php
/**
 * JSON API Endpoint: api/parent/notifications.php (JSON & API for parent/notifications.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/NotificationsModel.php';

$user = require_role('parent', true);
$data = getParentNotificationsCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
