<?php
/**
 * Controller: Admin RoutesController (MVC — Controller Layer for admin/routes.html)
 * Performs PHP validation on route path, start/end points, and stops.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/admin/RoutesModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    $name   = clean_input($_POST['name'] ?? '');
    $start  = clean_input($_POST['start_point'] ?? '');
    $end    = clean_input($_POST['end_point'] ?? 'AIUB');
    $stops  = clean_input($_POST['stops'] ?? '');

    if ($action === 'add' || $action === 'edit') {
        if (!validate_min_length($name, 3) || !validate_required($start) || !validate_required($end)) {
            flash_set('error', 'Route name, start point, and end point are required.');
        } else {
            try {
                if ($action === 'add') {
                    createRoute($pdo, $name, $start, $end, $stops);
                    flash_set('success', 'Route added successfully.');
                } else {
                    updateRoute($pdo, $id, $name, $start, $end, $stops);
                    flash_set('success', 'Route updated successfully.');
                }
            } catch (PDOException $ex) {
                flash_set('error', 'A route with that path name already exists.');
            }
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteRoute($pdo, $id);
        flash_set('success', 'Route deleted.');
    }
    redirect('routes.php');
}

$routes = getAllRoutes($pdo);
$flash  = flash_get();

require __DIR__ . '/../../views/admin/routes.view.php';
