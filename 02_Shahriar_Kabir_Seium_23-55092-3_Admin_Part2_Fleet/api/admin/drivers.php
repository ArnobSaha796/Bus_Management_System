<?php
/**
 * JSON API Endpoint: api/admin/drivers.php (JSON & API for admin/drivers.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/DriversModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $drv = getDriverById($pdo, $id);
        json_response(['success' => $drv !== null, 'data' => $drv], $drv ? 200 : 404);
    }
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => getAllDrivers($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action  = input_value('action');
    $id      = (int)input_value('id', '0');
    $name    = input_value('full_name');
    $phone   = input_value('phone');
    $license = strtoupper(input_value('license_number'));
    $bus     = input_value('assigned_bus');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_min_length($name, 3) || !validate_bd_phone($phone) || !validate_required($license) || !validate_required($bus)) {
            json_response(['success' => false, 'message' => 'Valid driver name, BD phone, license, and bus are required.'], 422);
        }
        try {
            if ($action === 'add') {
                $newId = createDriver($pdo, $name, $phone, $license, $bus);
                json_response(['success' => true, 'id' => $newId, 'message' => 'Driver registered.'], 201);
            }
            updateDriver($pdo, $id, $name, $phone, $license, $bus);
            json_response(['success' => true, 'message' => 'Driver updated.']);
        } catch (PDOException $e) {
            json_response(['success' => false, 'message' => 'License number already exists.'], 409);
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteDriver($pdo, $id);
        json_response(['success' => true, 'message' => 'Driver removed.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
