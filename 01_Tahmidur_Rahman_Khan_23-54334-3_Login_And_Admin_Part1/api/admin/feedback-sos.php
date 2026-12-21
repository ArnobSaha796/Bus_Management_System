<?php
/**
 * JSON API Endpoint: api/admin/feedback-sos.php (JSON & API for admin/feedback-sos.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/FeedbackSosModel.php';

require_role('admin', true);
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $fb = getFeedbackIssueById($pdo, $id);
        json_response(['success' => $fb !== null, 'data' => $fb], $fb ? 200 : 404);
    }
    $filter = clean_input($_GET['filter'] ?? 'all');
    $all = getAllFeedbackIssues($pdo);
    $filtered = array_values(array_filter($all, function ($f) use ($filter) {
        if ($filter === 'sos') return $f['category'] === 'SOS Emergency';
        if ($filter === 'complaint') return $f['category'] === 'Complaint';
        if ($filter === 'resolved') return $f['status'] === 'Resolved';
        return true;
    }));
    json_response(['success' => true, 'data' => $filtered]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');
    $id     = (int)input_value('id', '0');

    if ($action === 'resolve' && $id > 0) {
        resolveFeedbackIssue($pdo, $id);
        json_response(['success' => true, 'message' => 'Issue marked as Resolved.']);
    }
    if ($action === 'delete' && $id > 0) {
        deleteFeedbackIssue($pdo, $id);
        json_response(['success' => true, 'message' => 'Issue deleted.']);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
