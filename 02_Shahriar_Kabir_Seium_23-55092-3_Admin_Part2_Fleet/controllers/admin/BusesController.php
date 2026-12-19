<?php
/**
 * Controller: Admin BusesController (MVC — Controller Layer for admin/buses.html)
 * Performs PHP form validation and calls BusesModel.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/BusesModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action      = clean_input($_POST['action'] ?? '');
    $id          = (int)($_POST['id'] ?? 0);
    $busNumber   = clean_input($_POST['bus_number'] ?? '');
    $plateNumber = clean_input($_POST['plate_number'] ?? '') ?: 'N/A';
    $seats       = $_POST['seat_capacity'] ?? 40;
    $status      = clean_input($_POST['status'] ?? 'Active');

    if (!validate_allowed($status, ['Active', 'Maintenance', 'Inactive'])) {
        $status = 'Active';
    }

    if ($action === 'add' || $action === 'edit') {
        if (!validate_required($busNumber) || !validate_int_range($seats, 10, 60)) {
            flash_set('error', 'Bus Number is required and capacity must be between 10 and 60 seats.');
        } else {
            try {
                if ($action === 'add') {
                    createBus($pdo, $busNumber, $plateNumber, (int)$seats, $status);
                    flash_set('success', 'Bus "' . $busNumber . '" added successfully.');
                } else {
                    updateBus($pdo, $id, $busNumber, $plateNumber, (int)$seats, $status);
                    flash_set('success', 'Bus "' . $busNumber . '" updated successfully.');
                }
            } catch (PDOException $ex) {
                flash_set('error', 'A bus with that Bus Number already exists.');
            }
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteBus($pdo, $id);
        flash_set('success', 'Bus removed from the system.');
    }
    redirect('buses.php');
}

$buses = getAllBuses($pdo);
$flash = flash_get();

require __DIR__ . '/../../views/admin/buses.view.php';
