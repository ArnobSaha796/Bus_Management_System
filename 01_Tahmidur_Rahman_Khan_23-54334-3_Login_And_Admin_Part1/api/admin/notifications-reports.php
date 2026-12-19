<?php
/**
 * JSON API Endpoint: api/admin/notifications-reports.php (JSON & API for admin/notifications-reports.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/NotificationsReportsModel.php';

$admin = require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $notif = getNotificationById($pdo, $id);
        json_response(['success' => $notif !== null, 'data' => $notif], $notif ? 200 : 404);
    }
    $search = strtolower(clean_input($_GET['q'] ?? ''));
    $notifs = getAllNotifications($pdo);
    if ($search !== '') {
        $notifs = array_values(array_filter($notifs, function ($n) use ($search) {
            return str_contains(strtolower($n['title']), $search)
                || str_contains(strtolower($n['message']), $search)
                || str_contains(strtolower($n['audience']), $search);
        }));
    }
    json_response([
        'success' => true,
        'metrics' => getTransportReportMetrics($pdo),
        'data'    => $notifs,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');
    if ($action === 'delete' && $id > 0) {
        deleteNotification($pdo, $id);
        json_response(['success' => true, 'message' => 'Notification deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
