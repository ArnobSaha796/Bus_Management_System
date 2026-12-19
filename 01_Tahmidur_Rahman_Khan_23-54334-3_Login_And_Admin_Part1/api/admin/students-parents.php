<?php
/**
 * JSON API Endpoint: api/admin/students-parents.php (JSON & API for admin/students-parents.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/StudentsParentsModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $acc = getStudentAccountById($pdo, $id);
        if ($acc) {
            unset($acc['password_hash'], $acc['pin_hash'], $acc['remember_token_hash']);
        }
        json_response(['success' => $acc !== null, 'data' => $acc], $acc ? 200 : 404);
    }
    $filter = clean_input($_GET['filter'] ?? 'all');
    $all = getAllStudentAccounts($pdo);
    foreach ($all as &$row) {
        unset($row['password_hash'], $row['pin_hash'], $row['remember_token_hash']);
    }
    $filtered = array_values(array_filter($all, function ($s) use ($filter) {
        if ($filter === 'pending') return $s['status'] === 'Pending Approval';
        if ($filter === 'approved') return $s['status'] === 'Approved';
        return true;
    }));
    json_response(['success' => true, 'data' => $filtered]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');

    if ($action === 'approve' && $id > 0) {
        approveStudentAccount($pdo, $id);
        json_response(['success' => true, 'message' => 'Student account approved.']);
    }
    if ($action === 'delete' && $id > 0) {
        deleteAdminStudentAccount($pdo, $id);
        json_response(['success' => true, 'message' => 'Student account removed.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
