<?php
/**
 * JSON API Endpoint: api/admin/index.php (JSON & API for admin/index.html)
 * Returns live Admin Dashboard summary counts in JSON format.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/DashboardModel.php';

require_role('admin', true);
$stats = getAdminDashboardStats(db());

json_response([
    'success' => true,
    'data'    => $stats,
]);
