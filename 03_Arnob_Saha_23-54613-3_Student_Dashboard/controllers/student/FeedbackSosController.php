<?php
/**
 * Controller: Student FeedbackSosController (MVC — Controller Layer for student/feedback-sos.html)
 * Validates SOS emergency location/bus and transport feedback/complaint reports in PHP.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/FeedbackSosModel.php';

$user = require_role('student');
$pdo = db();

$student = getStudentForSupport($pdo, (int)$user['id'], $user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = clean_input($_POST['action'] ?? '');

    if ($action === 'sos') {
        $bus      = clean_input($_POST['bus_number'] ?? '');
        $location = clean_input($_POST['location'] ?? '');

        if (!validate_required($bus) || !validate_min_length($location, 3)) {
            flash_set('error', 'Please choose your bus and enter your current landmark (min 3 characters).');
        } else {
            submitEmergencySos($pdo, $student, $bus, $location);
            flash_set('success', 'Emergency SOS Alert dispatched to AIUB Transport Control for ' . $bus . '.');
        }
    } elseif ($action === 'feedback') {
        $reportType = clean_input($_POST['report_type'] ?? 'General Feedback');
        $bus        = clean_input($_POST['bus_number'] ?? '');
        $subject    = clean_input($_POST['subject'] ?? '');
        $desc       = clean_input($_POST['description'] ?? '');

        if (!validate_required($bus) || !validate_min_length($desc, 5)) {
            flash_set('error', 'Please select a bus route and enter a description (at least 5 characters).');
        } else {
            $category = ($reportType === 'General Feedback') ? 'Feedback' : 'Complaint';
            $fullDesc = ($subject !== '' ? '[' . $subject . '] ' : '') . $desc;
            submitStudentFeedbackReport($pdo, $student, $category, $bus, $fullDesc);
            flash_set('success', 'Your report has been sent to the Transport Administrator.');
        }
    }
    redirect('feedback-sos.php');
}

$buses     = getAvailableBusesForSupport($pdo);
$myReports = getRecentStudentSubmissions($pdo, $student['email']);
$flash     = flash_get();

require __DIR__ . '/../../views/student/feedback-sos.view.php';
