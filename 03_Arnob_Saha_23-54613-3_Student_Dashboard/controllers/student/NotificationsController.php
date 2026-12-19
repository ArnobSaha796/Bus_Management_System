<?php
/**
 * Controller: Student NotificationsController (MVC — Controller Layer for student/notifications.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/NotificationsModel.php';

$user = require_role('student');
$pdo = db();

$student = getStudentForNotifications($pdo, (int)$user['id'], $user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'mark_read' && $id > 0) {
        markNotificationRead($pdo, $id);
    } elseif ($action === 'mark_all') {
        markAllNotificationsRead($pdo);
        flash_set('success', 'All notifications marked as read.');
    }
    redirect('notifications.php' . (($_GET['filter'] ?? '') === 'unread' ? '?filter=unread' : ''));
}

$filter        = clean_input($_GET['filter'] ?? 'all');
$notifications = getStudentNotificationsList($pdo, $filter);
$flash         = flash_get();

require __DIR__ . '/../../views/student/notifications.view.php';
