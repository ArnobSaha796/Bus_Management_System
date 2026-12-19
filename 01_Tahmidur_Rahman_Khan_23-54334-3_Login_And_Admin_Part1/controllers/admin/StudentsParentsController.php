<?php
/**
 * Controller: Admin StudentsParentsController (MVC — Controller Layer for admin/students-parents.html)
 * Validates Student & Linked Parent Account actions in PHP.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/StudentsParentsModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'approve' && $id > 0) {
        approveStudentAccount($pdo, $id);
        flash_set('success', 'Student account approved.');
    } elseif ($action === 'add') {
        $name        = clean_input($_POST['full_name'] ?? '');
        $stuId       = clean_input($_POST['student_id'] ?? '');
        $bus         = clean_input($_POST['assigned_bus'] ?? 'Mirpur-01');
        $pickup      = clean_input($_POST['pickup_point'] ?? '');
        $parentName  = clean_input($_POST['guardian_name'] ?? '');
        $parentPhone = clean_input($_POST['guardian_phone'] ?? '');

        if (!validate_min_length($name, 3) || !validate_aiub_student_id($stuId)) {
            flash_set('error', 'Student Full Name and valid AIUB ID (XX-XXXXX-X) are required.');
        } elseif (!validate_bd_phone($parentPhone)) {
            flash_set('error', 'Enter a valid Bangladesh phone number for the Parent / Guardian.');
        } else {
            try {
                createAdminStudentAccount($pdo, $name, $stuId, $bus, $pickup, $parentName, $parentPhone);
                flash_set('success', 'Student account created for ' . $name . ' (Default password: student123).');
            } catch (PDOException $ex) {
                flash_set('error', 'A student with ID "' . $stuId . '" already exists.');
            }
        }
    } elseif ($action === 'edit' && $id > 0) {
        $name       = clean_input($_POST['full_name'] ?? '');
        $stuId      = clean_input($_POST['student_id'] ?? '');
        $parentName = clean_input($_POST['guardian_name'] ?? '');
        $status     = clean_input($_POST['status'] ?? 'Approved');
        if (!validate_allowed($status, ['Approved', 'Pending Approval', 'Deactivated'])) {
            $status = 'Approved';
        }

        if (!validate_min_length($name, 3) || !validate_aiub_student_id($stuId)) {
            flash_set('error', 'Student Full Name and valid AIUB ID (XX-XXXXX-X) are required.');
        } else {
            updateAdminStudentAccount($pdo, $id, $name, $stuId, $parentName, $status);
            flash_set('success', 'Account updated.');
        }
    } elseif ($action === 'delete' && $id > 0) {
        deleteAdminStudentAccount($pdo, $id);
        flash_set('success', 'Student account removed.');
    }
    redirect('students-parents.php');
}

$filter        = clean_input($_GET['filter'] ?? 'all');
$allStudents   = getAllStudentAccounts($pdo);
$pendingCount  = count(array_filter($allStudents, fn($s) => $s['status'] === 'Pending Approval'));
$approvedCount = count(array_filter($allStudents, fn($s) => $s['status'] === 'Approved'));

$students = array_filter($allStudents, function ($s) use ($filter) {
    if ($filter === 'pending') {
        return $s['status'] === 'Pending Approval';
    }
    if ($filter === 'approved') {
        return $s['status'] === 'Approved';
    }
    return true;
});

$busList = getAccountBusList($pdo);
$flash   = flash_get();

require __DIR__ . '/../../views/admin/students-parents.view.php';
