<?php
/**
 * Controller: Admin NotificationsReportsController (MVC — Controller Layer for admin/notifications-reports.html)
 * Validates notification broadcasts and loads transport summary metrics.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/NotificationsReportsModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action   = clean_input($_POST['action'] ?? '');
    $id       = (int)($_POST['id'] ?? 0);
    $title    = clean_input($_POST['title'] ?? '');
    $audience = clean_input($_POST['audience'] ?? 'All Registered Students & Parents');
    $type     = clean_input($_POST['alert_type'] ?? 'Announcement');
    $message  = clean_input($_POST['message'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_min_length($title, 3) || !validate_min_length($message, 5)) {
            flash_set('error', 'Notification title (min 3 chars) and message (min 5 chars) are required.');
        } elseif ($action === 'add') {
            createNotification($pdo, (int)$user['id'], $title, $message, $audience, $type);
            flash_set('success', 'Notification broadcast sent.');
        } else {
            updateNotification($pdo, $id, $title, $audience, $type, $message);
            flash_set('success', 'Notification updated.');
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteNotification($pdo, $id);
        flash_set('success', 'Notification log deleted.');
    }
    redirect('notifications-reports.php');
}

$metrics       = getTransportReportMetrics($pdo);
$activeBuses   = $metrics['activeBuses'];
$totalBuses    = $metrics['totalBuses'];
$seatsRow      = ['res' => $metrics['reservedSeats'], 'cap' => $metrics['seatCapacity']];
$activePasses  = $metrics['activePasses'];
$notifications = getAllNotifications($pdo);
$flash         = flash_get();

require __DIR__ . '/../../views/admin/notifications-reports.view.php';
