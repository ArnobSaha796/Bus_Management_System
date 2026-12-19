<?php
/**
 * JSON API Endpoint: api/student/feedback-sos.php (JSON & API for student/feedback-sos.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/FeedbackSosModel.php';

$user    = require_role('student', true);
$pdo     = db();
$student = getStudentForSupport($pdo, (int)$user['id'], $user);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response(['success' => true, 'data' => getRecentStudentSubmissions($pdo, $student['email'])]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action = input_value('action');

    if ($action === 'sos') {
        $bus      = input_value('bus_number');
        $location = input_value('location');
        if (!validate_required($bus) || !validate_min_length($location, 3)) {
            json_response(['success' => false, 'message' => 'Choose your bus and enter your current landmark (min 3 chars).'], 422);
        }
        $id = submitEmergencySos($pdo, $student, $bus, $location);
        json_response([
            'success' => true,
            'id'      => $id,
            'message' => 'Emergency SOS Alert dispatched to AIUB Transport Control for ' . $bus . '.',
            'recent'  => getRecentStudentSubmissions($pdo, $student['email']),
        ], 201);
    }

    if ($action === 'feedback') {
        $reportType = input_value('report_type', 'General Feedback');
        $bus        = input_value('bus_number');
        $subject    = input_value('subject');
        $desc       = input_value('description');

        if (!validate_required($bus) || !validate_min_length($desc, 5)) {
            json_response(['success' => false, 'message' => 'Select a bus route and enter a description (min 5 chars).'], 422);
        }
        $category = ($reportType === 'General Feedback') ? 'Feedback' : 'Complaint';
        $fullDesc = ($subject !== '' ? '[' . $subject . '] ' : '') . $desc;
        $id       = submitStudentFeedbackReport($pdo, $student, $category, $bus, $fullDesc);

        json_response([
            'success' => true,
            'id'      => $id,
            'message' => 'Your report has been sent to the Transport Administrator.',
            'recent'  => getRecentStudentSubmissions($pdo, $student['email']),
        ], 201);
    }

    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
