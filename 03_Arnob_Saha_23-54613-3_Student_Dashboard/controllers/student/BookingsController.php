<?php
/**
 * Controller: Student BookingsController (MVC — Controller Layer for student/bookings.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/BookingsModel.php';

$user = require_role('student');
$pdo = db();

$student     = getStudentForBookings($pdo, (int)$user['id'], $user);
$studentCode = $student['student_id'] ?: ('STU-' . $student['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action    = clean_input($_POST['action'] ?? '');
    $bookingId = (int)($_POST['id'] ?? 0);

    if ($action === 'cancel' && $bookingId > 0) {
        cancelStudentBooking($pdo, $bookingId, $studentCode, $student['email']);
        flash_set('success', 'Booking has been cancelled.');
    }
    redirect('bookings.php');
}

$bookings = getStudentBookingHistory($pdo, $studentCode, $student['email']);
$flash    = flash_get();
if (!$flash && ($_GET['booked'] ?? '') === '1') {
    $flash = ['type' => 'success', 'message' => 'Seat booking confirmed and added to your booking history.'];
}

require __DIR__ . '/../../views/student/bookings.view.php';
