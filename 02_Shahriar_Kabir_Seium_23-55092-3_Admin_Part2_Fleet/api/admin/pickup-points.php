<?php
/**
 * JSON API Endpoint: api/admin/pickup-points.php (JSON & API for admin/pickup-points.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/PickupPointsModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $pt = getPickupPointById($pdo, $id);
        json_response(['success' => $pt !== null, 'data' => $pt], $pt ? 200 : 404);
    }
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => getAllPickupPoints($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');
    $name   = input_value('name');
    $desc   = input_value('description');
    $route  = input_value('route_name');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($name) || !validate_required($desc) || !validate_required($route)) {
            json_response(['success' => false, 'message' => 'Point name, landmark description, and route are required.'], 422);
        }
        if ($action === 'add') {
            $newId = createPickupPoint($pdo, $name, $desc, $route);
            json_response(['success' => true, 'id' => $newId, 'message' => 'Pickup point added.'], 201);
        }
        updatePickupPoint($pdo, $id, $name, $desc, $route);
        json_response(['success' => true, 'message' => 'Pickup point updated.']);
    } elseif ($action === 'delete' && $id > 0) {
        deletePickupPoint($pdo, $id);
        json_response(['success' => true, 'message' => 'Pickup point deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
