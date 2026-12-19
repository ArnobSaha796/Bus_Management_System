<?php
/**
 * Model: Admin NotificationsReportsModel (MVC — Model Layer for admin/notifications-reports.html)
 * Transport report metrics & notification broadcast CRUD in MySQL.
 */

function getTransportReportMetrics(PDO $pdo): array
{
    $seatsRow = $pdo->query('SELECT COALESCE(SUM(reserved_seats),0) AS res, COALESCE(SUM(seat_capacity),0) AS cap FROM buses')->fetch();
    return [
        'activeBuses'   => (int)$pdo->query("SELECT COUNT(*) FROM buses WHERE status = 'Active'")->fetchColumn(),
        'totalBuses'    => (int)$pdo->query('SELECT COUNT(*) FROM buses')->fetchColumn(),
        'reservedSeats' => (int)($seatsRow['res'] ?? 0),
        'seatCapacity'  => (int)($seatsRow['cap'] ?? 0),
        'activePasses'  => (int)$pdo->query("SELECT COUNT(*) FROM bus_passes WHERE status = 'Approved'")->fetchColumn(),
        'onTimeRate'    => '96.4%',
    ];
}

function getAllNotifications(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM notifications ORDER BY id DESC')->fetchAll();
}

function getNotificationById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM notifications WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function createNotification(PDO $pdo, int $adminId, string $title, string $message, string $audience, string $type): int
{
    $stmt = $pdo->prepare(
        'INSERT INTO notifications (created_by, title, message, audience, alert_type, sent_time, delivery_status, is_unread)
         VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
    );
    $stmt->execute([
        $adminId,
        $title,
        $message,
        $audience,
        $type,
        'Today, ' . date('h:i A'),
        'Delivered to ' . $audience,
    ]);
    return (int)$pdo->lastInsertId();
}

function updateNotification(PDO $pdo, int $id, string $title, string $audience, string $type, string $message): void
{
    $stmt = $pdo->prepare('UPDATE notifications SET title = ?, audience = ?, alert_type = ?, message = ? WHERE id = ?');
    $stmt->execute([$title, $audience, $type, $message, $id]);
}

function deleteNotification(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM notifications WHERE id = ?');
    $stmt->execute([$id]);
}
