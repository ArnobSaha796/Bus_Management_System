<?php
/**
 * Model: Student DashboardModel (MVC — Model Layer for student/index.html)
 */

function getLoggedStudentRecord(PDO $pdo, array $sessionUser): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$sessionUser['id']]);
    return $stmt->fetch() ?: $sessionUser;
}

function getStudentDashboardSummary(PDO $pdo, array $student): array
{
    $passStmt = $pdo->prepare('SELECT status, pass_type FROM bus_passes WHERE student_id = ? OR student_email = ? ORDER BY id DESC LIMIT 1');
    $passStmt->execute([$student['student_id'] ?? '', $student['email']]);
    $latestPass = $passStmt->fetch() ?: null;

    $bookingStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE (student_id = ? OR student_email = ?) AND status = 'Confirmed'");
    $bookingStmt->execute([$student['student_id'] ?? '', $student['email']]);
    $activeBookings = (int)$bookingStmt->fetchColumn();

    $scheduleCount = (int)$pdo->query('SELECT COUNT(*) FROM schedules')->fetchColumn();
    $unreadAlerts  = (int)$pdo->query('SELECT COUNT(*) FROM notifications WHERE is_unread = 1')->fetchColumn();

    return [
        'latestPass'     => $latestPass,
        'activeBookings' => $activeBookings,
        'scheduleCount'  => $scheduleCount,
        'unreadAlerts'   => $unreadAlerts,
    ];
}
