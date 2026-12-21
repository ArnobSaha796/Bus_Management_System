<?php
/**
 * Controller: Admin FeedbackSosController (MVC — Controller Layer for admin/feedback-sos.html)
 * Validates feedback, complaints, and emergency SOS resolutions in PHP.
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/admin/FeedbackSosModel.php';

$user = require_role('admin');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'resolve' && $id > 0) {
        resolveFeedbackIssue($pdo, $id);
        flash_set('success', 'Issue marked as Resolved.');
    } elseif ($action === 'add') {
        $byInput  = clean_input($_POST['submitted_by'] ?? '');
        $category = clean_input($_POST['category'] ?? 'Complaint');
        $bus      = clean_input($_POST['bus_number'] ?? 'Gazipur-01');
        $location = clean_input($_POST['location'] ?? '');
        $desc     = clean_input($_POST['description'] ?? '');

        if (!validate_allowed($category, ['SOS Emergency', 'Complaint', 'Feedback'])) {
            $category = 'Complaint';
        }

        if (!validate_required($byInput) || !validate_required($location) || !validate_min_length($desc, 5)) {
            flash_set('error', 'Submitted by, location, and detailed description (min 5 chars) are required.');
        } else {
            createFeedbackIssue($pdo, $byInput, $category, $bus, $location, $desc);
            flash_set('success', 'Issue logged in system.');
        }
    } elseif ($action === 'edit' && $id > 0) {
        $category = clean_input($_POST['category'] ?? 'Complaint');
        $status   = clean_input($_POST['status'] ?? 'Resolved');
        $note     = clean_input($_POST['resolution_note'] ?? '');

        if (!validate_allowed($category, ['SOS Emergency', 'Complaint', 'Feedback'])) {
            $category = 'Complaint';
        }
        if (!validate_allowed($status, ['Urgent', 'In Review', 'Resolved'])) {
            $status = 'Resolved';
        }

        updateFeedbackIssue($pdo, $id, $category, $status, $note);
        flash_set('success', 'Issue status updated.');
    } elseif ($action === 'delete' && $id > 0) {
        deleteFeedbackIssue($pdo, $id);
        flash_set('success', 'Issue record deleted.');
    }
    redirect('feedback-sos.php');
}

$filter    = clean_input($_GET['filter'] ?? 'all');
$allIssues = getAllFeedbackIssues($pdo);
$sosCount  = count(array_filter($allIssues, fn($f) => $f['category'] === 'SOS Emergency'));
$compCount = count(array_filter($allIssues, fn($f) => $f['category'] === 'Complaint'));
$resCount  = count(array_filter($allIssues, fn($f) => $f['status'] === 'Resolved'));

$issues = array_filter($allIssues, function ($f) use ($filter) {
    if ($filter === 'sos') {
        return $f['category'] === 'SOS Emergency';
    }
    if ($filter === 'complaint') {
        return $f['category'] === 'Complaint';
    }
    if ($filter === 'resolved') {
        return $f['status'] === 'Resolved';
    }
    return true;
});

$busList = getFeedbackBusList($pdo);
$flash   = flash_get();

require __DIR__ . '/../../views/admin/feedback-sos.view.php';
