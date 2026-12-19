<?php
/**
 * Controller: Parent NotificationsController (MVC — Controller Layer for parent/notifications.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/NotificationsModel.php';

$user          = require_role('parent');
$data          = getParentNotificationsCard(db(), $user);
$notifications = $data['notifications'];
$unreadCount   = $data['unreadCount'];

require __DIR__ . '/../../views/parent/notifications.view.php';
