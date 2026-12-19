<?php
/**
 * Controller: Admin PickupPointsController (MVC — Controller Layer for admin/pickup-points.html)
 * Performs PHP validation on pickup stop name, landmark description, and route.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/PickupPointsModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action    = clean_input($_POST['action'] ?? '');
    $id        = (int)($_POST['id'] ?? 0);
    $name      = clean_input($_POST['name'] ?? '');
    $desc      = clean_input($_POST['description'] ?? '');
    $routeName = clean_input($_POST['route_name'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($name) || !validate_required($desc) || !validate_required($routeName)) {
            flash_set('error', 'Point name, landmark description, and route are required.');
        } elseif ($action === 'add') {
            createPickupPoint($pdo, $name, $desc, $routeName);
            flash_set('success', 'Pickup point "' . $name . '" added.');
        } else {
            updatePickupPoint($pdo, $id, $name, $desc, $routeName);
            flash_set('success', 'Pickup point "' . $name . '" updated.');
        }
    } elseif ($action === 'delete' && $id > 0) {
        deletePickupPoint($pdo, $id);
        flash_set('success', 'Pickup point deleted.');
    }
    redirect('pickup-points.php');
}

$points    = getAllPickupPoints($pdo);
$routeList = getRouteNamesList($pdo);
$flash     = flash_get();

require __DIR__ . '/../../views/admin/pickup-points.view.php';
