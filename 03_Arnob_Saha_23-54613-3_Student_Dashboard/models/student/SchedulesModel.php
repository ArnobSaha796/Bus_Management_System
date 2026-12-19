<?php
/**
 * Model: Student SchedulesModel (MVC — Model Layer for student/schedules.html)
 */

function getStudentForSchedule(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function searchBusSchedules(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM schedules WHERE route_name LIKE ? OR bus_number LIKE ? ORDER BY departure_time ASC, id ASC');
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM schedules ORDER BY departure_time ASC, id ASC')->fetchAll();
}

function findScheduleToBook(PDO $pdo, int $scheduleId): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM schedules WHERE id = ? LIMIT 1');
    $stmt->execute([$scheduleId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function isSeatAlreadyBooked(PDO $pdo, string $busNumber, string $bookingDate, string $departureTime, string $seatNumber): bool
{
    $stmt = $pdo->prepare(
        "SELECT id FROM bookings
         WHERE bus_number = ? AND booking_date = ? AND departure_time = ? AND seat_number = ? AND status = 'Confirmed'
         LIMIT 1"
    );
    $stmt->execute([$busNumber, $bookingDate, $departureTime, $seatNumber]);
    return (bool)$stmt->fetch();
}

function createStudentSeatBooking(PDO $pdo, array $student, array $schedule, string $bookingDate, string $seatNumber): int
{
    $studentCode = $student['student_id'] ?: ('STU-' . $student['id']);
    $stmt = $pdo->prepare(
        "INSERT INTO bookings (
            user_id, schedule_id, student_id, student_email,
            booking_date, route_name, bus_number, departure_time, seat_number, status
         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')"
    );
    $stmt->execute([
        (int)$student['id'],
        (int)$schedule['id'],
        $studentCode,
        $student['email'],
        $bookingDate,
        $schedule['route_name'],
        $schedule['bus_number'],
        $schedule['departure_time'],
        $seatNumber,
    ]);
    return (int)$pdo->lastInsertId();
}
