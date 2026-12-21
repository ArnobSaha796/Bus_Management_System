<?php
/**
 * Controller: Admin PendingPassesController (MVC — Controller Layer for admin/pending-passes.html)
 * Validates pass payments, approvals, and CRUD requests in PHP.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/PendingPassesModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'approve' && $id > 0) {
        approveBusPass($pdo, $id);
        flash_set('success', 'Bus pass approved and payment verified.');
    } elseif ($action === 'verify' && $id > 0) {
        verifyPassPayment($pdo, $id);
        flash_set('success', 'Payment transaction verified.');
    } elseif ($action === 'add') {
        $email    = strtolower(clean_input($_POST['student_email'] ?? ''));
        $passType = clean_input($_POST['pass_type'] ?? 'Monthly Pass (Two-Way)');
        $bus      = clean_input($_POST['bus_number'] ?? 'Mirpur-01');
        $trx      = clean_input($_POST['trx_id'] ?? '');
        $status   = clean_input($_POST['status'] ?? 'Pending');
        if (!validate_allowed($status, ['Pending', 'Approved', 'Declined'])) {
            $status = 'Pending';
        }

        if (!validate_email_format($email) || !validate_required($trx)) {
            flash_set('error', 'Valid student email and payment Transaction ID are required.');
        } else {
            createPassRequest($pdo, $email, $passType, $bus, $trx, $status);
            flash_set('success', 'Pass request created for ' . $email . '.');
        }
    } elseif ($action === 'edit' && $id > 0) {
        $email    = strtolower(clean_input($_POST['student_email'] ?? ''));
        $passType = clean_input($_POST['pass_type'] ?? 'Monthly Pass (Two-Way)');
        $price    = clean_input($_POST['price'] ?? '2,200 BDT');
        $verified = (($_POST['payment_verified'] ?? '1') === '1') ? 1 : 0;
        $status   = clean_input($_POST['status'] ?? 'Pending');
        if (!validate_allowed($status, ['Pending', 'Approved', 'Declined'])) {
            $status = 'Pending';
        }

        if (!validate_email_format($email) || !validate_required($price)) {
            flash_set('error', 'Valid student email and pass price are required.');
        } else {
            updatePassRequest($pdo, $id, $email, $passType, $price, $verified, $status);
            flash_set('success', 'Pass request updated.');
        }
    } elseif ($action === 'delete' && $id > 0) {
        deletePassRequest($pdo, $id);
        flash_set('success', 'Pass request removed.');
    }
    redirect('pending-passes.php');
}

$filter        = clean_input($_GET['filter'] ?? 'all');
$allPasses     = getAllBusPasses($pdo);
$pendingCount  = count(array_filter($allPasses, fn($p) => $p['status'] === 'Pending'));
$approvedCount = count(array_filter($allPasses, fn($p) => $p['status'] === 'Approved'));

$passes = array_filter($allPasses, function ($p) use ($filter) {
    if ($filter === 'pending') {
        return $p['status'] === 'Pending';
    }
    if ($filter === 'approved') {
        return $p['status'] === 'Approved';
    }
    return true;
});

$busList = getPassBusList($pdo);
$flash   = flash_get();

require __DIR__ . '/../../views/admin/pending-passes.view.php';
