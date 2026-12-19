<?php
/**
 * Controller: Admin DashboardController (MVC — Controller Layer for admin/index.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/DashboardModel.php';

$user = require_role('admin');
$pdo = db();
$activeNav = 'home';

$stats = getAdminDashboardStats($pdo);
extract($stats);

require __DIR__ . '/../../views/admin/index.view.php';
