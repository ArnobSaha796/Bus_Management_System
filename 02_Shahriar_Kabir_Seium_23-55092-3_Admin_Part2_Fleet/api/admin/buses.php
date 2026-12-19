<?php
/**
 * JSON API Endpoint: api/admin/buses.php (JSON & API for admin/buses.html)
 * GET  -> Returns all buses (with optional ?q= search) or single bus (?id=)
 * POST -> Adds, updates, or deletes a bus with CSRF & PHP Validation
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/BusesModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $bus = getBusById($pdo, $id);
        json_response(['success' => $bus !== null, 'data' => $bus], $bus ? 200 : 404);
    }
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => getAllBuses($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');
    $busNo  = input_value('bus_number');
    $plate  = input_value('plate_number') ?: 'N/A';
    $seats  = input_value('seat_capacity', '40');
    $status = input_value('status', 'Active');
    if (!validate_allowed($status, ['Active', 'Maintenance', 'Inactive'])) {
        $status = 'Active';
    }

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($busNo) || !validate_int_range($seats, 10, 60)) {
            json_response(['success' => false, 'message' => 'Bus Number is required and seats must be 10–60.'], 422);
        }
        try {
            if ($action === 'add') {
                $newId = createBus($pdo, $busNo, $plate, (int)$seats, $status);
                json_response(['success' => true, 'id' => $newId, 'message' => 'Bus added successfully.'], 201);
            }
            updateBus($pdo, $id, $busNo, $plate, (int)$seats, $status);
            json_response(['success' => true, 'message' => 'Bus updated successfully.']);
        } catch (PDOException $e) {
            json_response(['success' => false, 'message' => 'Bus Number already exists.'], 409);
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteBus($pdo, $id);
        json_response(['success' => true, 'message' => 'Bus deleted successfully.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
