<?php
/**
 * Controller: Parent NotificationsController (MVC — Controller Layer for parent/notifications.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/NotificationsModel.php';

$user          = require_role('parent');
$data          = getParentNotificationsCard(db(), $user);
$notifications = $data['notifications'];
$unreadCount   = $data['unreadCount'];

require __DIR__ . '/../../views/parent/notifications.view.php';
