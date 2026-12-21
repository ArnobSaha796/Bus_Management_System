<?php
/**
 * Model: Student BookingsModel (MVC — Model Layer for student/bookings.html)
 */

function getStudentForBookings(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function getStudentBookingHistory(PDO $pdo, string $studentCode, string $email): array
{
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE student_id = ? OR student_email = ? ORDER BY id DESC');
    $stmt->execute([$studentCode, $email]);
    return $stmt->fetchAll();
}

function cancelStudentBooking(PDO $pdo, int $bookingId, string $studentCode, string $email): bool
{
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND (student_id = ? OR student_email = ?)");
    $stmt->execute([$bookingId, $studentCode, $email]);
    return $stmt->rowCount() > 0;
}
