<?php
/**
 * JSON API Endpoint: api/student/bookings.php (JSON & API for student/bookings.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/BookingsModel.php';

$user        = require_role('student', true);
$pdo         = db();
$student     = getStudentForBookings($pdo, (int)$user['id'], $user);
$studentCode = $student['student_id'] ?: ('STU-' . $student['id']);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response(['success' => true, 'data' => getStudentBookingHistory($pdo, $studentCode, $student['email'])]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $action    = input_value('action');
    $bookingId = (int)input_value('id', '0');

    if ($action === 'cancel' && $bookingId > 0) {
        $cancelled = cancelStudentBooking($pdo, $bookingId, $studentCode, $student['email']);
        json_response([
            'success' => $cancelled,
            'message' => $cancelled ? 'Booking has been cancelled.' : 'Booking not found.',
        ], $cancelled ? 200 : 404);
    }
    json_response(['success' => false, 'message' => 'Invalid action.'], 400);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
