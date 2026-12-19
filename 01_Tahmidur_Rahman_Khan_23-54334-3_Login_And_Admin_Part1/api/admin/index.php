<?php
/**
 * JSON API Endpoint: api/admin/index.php (JSON & API for admin/index.html)
 * Returns live Admin Dashboard summary counts in JSON format.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/DashboardModel.php';

require_role('admin', true);
$stats = getAdminDashboardStats(db());

json_response([
    'success' => true,
    'data'    => $stats,
]);
