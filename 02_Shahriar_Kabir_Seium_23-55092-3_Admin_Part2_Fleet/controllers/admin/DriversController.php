<?php
/**
 * Controller: Admin DriversController (MVC — Controller Layer for admin/drivers.html)
 * Performs PHP validation on driver name, phone, license, and assigned bus.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/DriversModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action      = clean_input($_POST['action'] ?? '');
    $id          = (int)($_POST['id'] ?? 0);
    $fullName    = clean_input($_POST['full_name'] ?? '');
    $phone       = clean_input($_POST['phone'] ?? '');
    $license     = strtoupper(clean_input($_POST['license_number'] ?? ''));
    $assignedBus = clean_input($_POST['assigned_bus'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_min_length($fullName, 3) || !validate_required($license) || !validate_required($assignedBus)) {
            flash_set('error', 'Driver full name (min 3 chars), license number, and assigned bus are required.');
        } elseif (!validate_bd_phone($phone)) {
            flash_set('error', 'Please enter a valid Bangladesh mobile number for the driver.');
        } else {
            try {
                if ($action === 'add') {
                    createDriver($pdo, $fullName, $phone, $license, $assignedBus);
                    flash_set('success', 'Driver "' . $fullName . '" registered.');
                } else {
                    updateDriver($pdo, $id, $fullName, $phone, $license, $assignedBus);
                    flash_set('success', 'Driver "' . $fullName . '" updated.');
                }
            } catch (PDOException $ex) {
                flash_set('error', 'A driver with that BRTA license number already exists.');
            }
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteDriver($pdo, $id);
        flash_set('success', 'Driver removed from the system.');
    }
    redirect('drivers.php');
}

$drivers = getAllDrivers($pdo);
$busList = getBusNumberList($pdo);
$flash   = flash_get();

require __DIR__ . '/../../views/admin/drivers.view.php';
