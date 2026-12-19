<?php
/**
 * JSON API Endpoint: api/student/schedules.php (JSON & API for student/schedules.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/SchedulesModel.php';

$user    = require_role('student', true);
$pdo     = db();
$student = getStudentForSchedule($pdo, (int)$user['id'], $user);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $search = clean_input($_GET['q'] ?? '');
    json_response(['success' => true, 'data' => searchBusSchedules($pdo, $search)]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $scheduleId  = (int)input_value('schedule_id', '0');
    $bookingDate = input_value('booking_date');
    $seatNumber  = strtoupper(input_value('seat_number'));

    $schedule = findScheduleToBook($pdo, $scheduleId);
    if (!$schedule) {
        json_response(['success' => false, 'message' => 'Selected schedule was not found.'], 404);
    }
    if (!validate_date($bookingDate) || !validate_seat_number($seatNumber)) {
        json_response(['success' => false, 'message' => 'Enter a valid travel date and seat code (e.g., B-05).'], 422);
    }
    if (isSeatAlreadyBooked($pdo, $schedule['bus_number'], $bookingDate, $schedule['departure_time'], $seatNumber)) {
        json_response(['success' => false, 'message' => 'Seat ' . $seatNumber . ' is already booked on that trip.'], 409);
    }

    $bookingId = createStudentSeatBooking($pdo, $student, $schedule, $bookingDate, $seatNumber);
    json_response([
        'success'   => true,
        'bookingId' => $bookingId,
        'message'   => 'Seat booking confirmed for ' . $schedule['bus_number'] . ' (' . $bookingDate . ').',
        'redirect'  => 'bookings.php?booked=1',
    ], 201);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
