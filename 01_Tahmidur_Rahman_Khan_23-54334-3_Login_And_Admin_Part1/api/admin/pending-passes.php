<?php
/**
 * JSON API Endpoint: api/admin/pending-passes.php (JSON & API for admin/pending-passes.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/PendingPassesModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $pass = getBusPassById($pdo, $id);
        json_response(['success' => $pass !== null, 'data' => $pass], $pass ? 200 : 404);
    }
    $filter = clean_input($_GET['filter'] ?? 'all');
    $all = getAllBusPasses($pdo);
    $filtered = array_values(array_filter($all, function ($p) use ($filter) {
        if ($filter === 'pending') return $p['status'] === 'Pending';
        if ($filter === 'approved') return $p['status'] === 'Approved';
        return true;
    }));
    json_response(['success' => true, 'data' => $filtered]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');

    if ($action === 'approve' && $id > 0) {
        approveBusPass($pdo, $id);
        json_response(['success' => true, 'message' => 'Pass approved.']);
    }
    if ($action === 'verify' && $id > 0) {
        verifyPassPayment($pdo, $id);
        json_response(['success' => true, 'message' => 'Payment verified.']);
    }
    if ($action === 'delete' && $id > 0) {
        deletePassRequest($pdo, $id);
        json_response(['success' => true, 'message' => 'Pass deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
