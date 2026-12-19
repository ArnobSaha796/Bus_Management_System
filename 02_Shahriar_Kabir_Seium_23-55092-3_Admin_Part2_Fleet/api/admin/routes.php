<?php
/**
 * JSON API Endpoint: api/admin/routes.php (JSON & API for admin/routes.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/RoutesModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $rt = getRouteById($pdo, $id);
        json_response(['success' => $rt !== null, 'data' => $rt], $rt ? 200 : 404);
    }
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => getAllRoutes($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');
    $name   = input_value('name');
    $start  = input_value('start_point');
    $end    = input_value('end_point', 'AIUB');
    $stops  = input_value('stops');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_min_length($name, 3) || !validate_required($start) || !validate_required($end)) {
            json_response(['success' => false, 'message' => 'Route name, start point, and end point are required.'], 422);
        }
        if ($action === 'add') {
            $newId = createRoute($pdo, $name, $start, $end, $stops);
            json_response(['success' => true, 'id' => $newId, 'message' => 'Route created.'], 201);
        }
        updateRoute($pdo, $id, $name, $start, $end, $stops);
        json_response(['success' => true, 'message' => 'Route updated.']);
    } elseif ($action === 'delete' && $id > 0) {
        deleteRoute($pdo, $id);
        json_response(['success' => true, 'message' => 'Route deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
