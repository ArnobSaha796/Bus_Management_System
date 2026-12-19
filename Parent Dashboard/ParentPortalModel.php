<?php
/**
 * Model: Shared ParentPortalModel (Base Model helper for Parent Portal MVC Models)
 * Resolves the linked AIUB student, assigned bus, driver, route stops, pass, bookings, and alerts.
 */

function loadParentPortalData(PDO $pdo, array $sessionUser): array
{
    $pStmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $pStmt->execute([$sessionUser['id']]);
    $parent = $pStmt->fetch() ?: $sessionUser;
    unset($parent['password_hash'], $parent['pin_hash'], $parent['remember_token_hash']);

    $linkedId = $parent['linked_student_id'] ?: ($sessionUser['linked_student_id'] ?? '');
    $sStmt = $pdo->prepare("SELECT * FROM users WHERE role = 'student' AND student_id = ? LIMIT 1");
    $sStmt->execute([$linkedId]);
    $student = $sStmt->fetch() ?: [
        'full_name'     => $parent['linked_student_name'] ?: 'Linked Student',
        'student_id'    => $linkedId ?: 'N/A',
        'email'         => '',
        'department'    => 'CSE (FST)',
        'assigned_bus'  => 'Mirpur-01',
        'pickup_point'  => 'Mirpur 12 Metro Station',
        'default_shift' => '08:00 AM',
        'seat_label'    => 'B-04 (Window)',
        'travel_status' => 'Onboard · In Transit',
        'status'        => 'Approved',
    ];
    unset($student['password_hash'], $student['pin_hash'], $student['remember_token_hash']);

    $busName = $student['assigned_bus'] ?: 'Mirpur-01';

    $busStmt = $pdo->prepare('SELECT * FROM buses WHERE bus_number = ? LIMIT 1');
    $busStmt->execute([$busName]);
    $bus = $busStmt->fetch() ?: [
        'bus_number'     => $busName,
        'plate_number'   => 'DHAKA METRO-BA 14-8925',
        'seat_capacity'  => 40,
        'reserved_seats' => 36,
        'status'         => 'Active',
    ];

    $drvStmt = $pdo->prepare('SELECT * FROM drivers WHERE assigned_bus = ? LIMIT 1');
    $drvStmt->execute([$busName]);
    $driver = $drvStmt->fetch() ?: [
        'full_name'    => 'Md. Rafiqul Islam',
        'phone'        => '+880 1712-458920',
        'helper_phone' => '+880 1819-554210',
    ];

    $schStmt = $pdo->prepare('SELECT * FROM schedules WHERE bus_number = ? ORDER BY id ASC LIMIT 1');
    $schStmt->execute([$busName]);
    $schedule = $schStmt->fetch() ?: [
        'days_of_week'   => 'Sunday - Thursday',
        'departure_time' => '06:00:00',
        'return_time'    => '04:30 PM',
        'route_name'     => 'Mirpur 12 → Agargaon → Mohakhali → Banani → AIUB',
    ];

    $rtStmt = $pdo->prepare('SELECT * FROM routes WHERE name = ? LIMIT 1');
    $rtStmt->execute([$schedule['route_name']]);
    $route = $rtStmt->fetch() ?: [
        'route_code' => 'RT-05',
        'stops'      => 'Mirpur 12, Agargaon, Mohakhali, Banani',
    ];

    $stops     = array_values(array_filter(array_map('trim', explode(',', $route['stops'] ?? ''))));
    $startStop = $stops[0] ?? 'Origin';
    $midStop   = $stops[(int)floor(count($stops) / 2)] ?? ($stops[1] ?? 'Midpoint');
    $endStop   = $stops[count($stops) - 1] ?? 'AIUB Campus';

    $passStmt = $pdo->prepare('SELECT * FROM bus_passes WHERE student_id = ? OR student_email = ? ORDER BY id DESC LIMIT 1');
    $passStmt->execute([$student['student_id'], $student['email'] ?? '']);
    $pass = $passStmt->fetch() ?: null;

    $bkStmt = $pdo->prepare('SELECT * FROM bookings WHERE student_id = ? OR student_email = ? ORDER BY id DESC LIMIT 3');
    $bkStmt->execute([$student['student_id'], $student['email'] ?? '']);
    $bookings = $bkStmt->fetchAll();

    $notifications = $pdo->query('SELECT * FROM notifications ORDER BY id DESC LIMIT 4')->fetchAll();
    $unreadCount   = (int)$pdo->query('SELECT COUNT(*) FROM notifications WHERE is_unread = 1')->fetchColumn();

    return [
        'parent'        => $parent,
        'student'       => $student,
        'bus'           => $bus,
        'driver'        => $driver,
        'schedule'      => $schedule,
        'route'         => $route,
        'stops'         => ['start' => $startStop, 'current' => $midStop, 'end' => $endStop],
        'pass'          => $pass,
        'bookings'      => $bookings,
        'notifications' => $notifications,
        'unreadCount'   => $unreadCount,
    ];
}
