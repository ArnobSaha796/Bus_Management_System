<?php
/**
 * JSON API Endpoint: api/student/notifications.php (JSON & API for student/notifications.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/NotificationsModel.php';

require_role('student', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = clean_input($_GET['filter'] ?? 'all');
    json_response(['success' => true, 'data' => getStudentNotificationsList($pdo, $filter)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');

    if ($action === 'mark_read' && $id > 0) {
        markNotificationRead($pdo, $id);
        json_response(['success' => true, 'message' => 'Notification marked as read.']);
    }
    if ($action === 'mark_all') {
        markAllNotificationsRead($pdo);
        json_response(['success' => true, 'message' => 'All notifications marked as read.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
