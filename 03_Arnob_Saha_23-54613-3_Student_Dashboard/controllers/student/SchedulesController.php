<?php
/**
 * Controller: Student SchedulesController (MVC — Controller Layer for student/schedules.html)
 * Validates trip booking date, seat format, and duplicate seat reservations in PHP.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/SchedulesModel.php';

$user = require_role('student');
$pdo = db();

$student = getStudentForSchedule($pdo, (int)$user['id'], $user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $scheduleId  = (int)($_POST['schedule_id'] ?? 0);
    $bookingDate = clean_input($_POST['booking_date'] ?? '');
    $seatNumber  = strtoupper(clean_input($_POST['seat_number'] ?? ''));

    $schedule = findScheduleToBook($pdo, $scheduleId);
    if (!$schedule) {
        flash_set('error', 'Selected schedule was not found.');
        redirect('schedules.php');
    }
    if (!validate_date($bookingDate) || !validate_seat_number($seatNumber)) {
        flash_set('error', 'Please enter a valid travel date and seat code (e.g., B-05).');
        redirect('schedules.php');
    }
    if (isSeatAlreadyBooked($pdo, $schedule['bus_number'], $bookingDate, $schedule['departure_time'], $seatNumber)) {
        flash_set('error', 'Seat ' . $seatNumber . ' is already reserved on ' . $schedule['bus_number'] . ' for ' . $bookingDate . '.');
        redirect('schedules.php');
    }

    createStudentSeatBooking($pdo, $student, $schedule, $bookingDate, $seatNumber);
    flash_set('success', 'Seat booking confirmed for ' . $schedule['bus_number'] . ' (' . $bookingDate . ').');
    redirect('bookings.php?booked=1');
}

$search    = clean_input($_GET['q'] ?? '');
$schedules = searchBusSchedules($pdo, $search);
$flash     = flash_get();

require __DIR__ . '/../../views/student/schedules.view.php';
