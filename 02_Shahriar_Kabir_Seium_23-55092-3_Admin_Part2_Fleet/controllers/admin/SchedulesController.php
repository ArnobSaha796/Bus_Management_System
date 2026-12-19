<?php
/**
 * Controller: Admin SchedulesController (MVC — Controller Layer for admin/schedules.html)
 * Performs PHP validation on days, departure time, bus, and route.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/SchedulesModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    $days   = clean_input($_POST['days_of_week'] ?? 'Sunday - Thursday');
    $time   = clean_input($_POST['departure_time'] ?? '');
    $bus    = clean_input($_POST['bus_number'] ?? '');
    $route  = clean_input($_POST['route_name'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($days) || !validate_required($time) || !validate_required($bus) || !validate_required($route)) {
            flash_set('error', 'All schedule fields (days, departure time, bus, and route) are required.');
        } elseif ($action === 'add') {
            createSchedule($pdo, $days, $time, $bus, $route);
            flash_set('success', 'Schedule added successfully.');
        } else {
            updateSchedule($pdo, $id, $days, $time, $bus, $route);
            flash_set('success', 'Schedule updated successfully.');
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteSchedule($pdo, $id);
        flash_set('success', 'Schedule deleted.');
    }
    redirect('schedules.php');
}

$schedules = getAllSchedules($pdo);
$lists     = getScheduleFormLists($pdo);
$busList   = $lists['buses'];
$routeList = $lists['routes'];
$flash     = flash_get();

require __DIR__ . '/../../views/admin/schedules.view.php';
