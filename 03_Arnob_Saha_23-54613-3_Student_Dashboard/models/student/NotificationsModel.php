<?php
/**
 * Model: Student NotificationsModel (MVC — Model Layer for student/notifications.html)
 */

function getStudentForNotifications(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function getStudentNotificationsList(PDO $pdo, string $filter = 'all'): array
{
    if ($filter === 'unread') {
        return $pdo->query('SELECT * FROM notifications WHERE is_unread = 1 ORDER BY id DESC')->fetchAll();
    }
    return $pdo->query('SELECT * FROM notifications ORDER BY id DESC')->fetchAll();
}

function markNotificationRead(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('UPDATE notifications SET is_unread = 0 WHERE id = ?');
    $stmt->execute([$id]);
}

function markAllNotificationsRead(PDO $pdo): void
{
    $pdo->exec('UPDATE notifications SET is_unread = 0 WHERE is_unread = 1');
}
