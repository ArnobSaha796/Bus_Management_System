<?php
/**
 * Model: Parent NotificationsModel (MVC — Model Layer for parent/notifications.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentNotificationsCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'notifications' => $data['notifications'],
        'unreadCount'   => $data['unreadCount'],
    ];
}
