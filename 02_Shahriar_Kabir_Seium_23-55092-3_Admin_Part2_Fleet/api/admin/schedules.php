<?php
/**
 * JSON API Endpoint: api/admin/schedules.php (JSON & API for admin/schedules.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/SchedulesModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $sch = getScheduleById($pdo, $id);
        json_response(['success' => $sch !== null, 'data' => $sch], $sch ? 200 : 404);
    }
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => getAllSchedules($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');
    $days   = input_value('days_of_week', 'Sunday - Thursday');
    $time   = input_value('departure_time');
    $bus    = input_value('bus_number');
    $route  = input_value('route_name');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($days) || !validate_required($time) || !validate_required($bus) || !validate_required($route)) {
            json_response(['success' => false, 'message' => 'All schedule fields are required.'], 422);
        }
        if ($action === 'add') {
            $newId = createSchedule($pdo, $days, $time, $bus, $route);
            json_response(['success' => true, 'id' => $newId, 'message' => 'Schedule created.'], 201);
        }
        updateSchedule($pdo, $id, $days, $time, $bus, $route);
        json_response(['success' => true, 'message' => 'Schedule updated.']);
    } elseif ($action === 'delete' && $id > 0) {
        deleteSchedule($pdo, $id);
        json_response(['success' => true, 'message' => 'Schedule deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
