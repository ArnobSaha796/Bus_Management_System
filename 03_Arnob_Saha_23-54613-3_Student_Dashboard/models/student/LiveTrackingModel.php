<?php
/**
 * Model: Student LiveTrackingModel (MVC — Model Layer for student/live-tracking.html)
 */

function getLiveTrackingPayload(PDO $pdo, int $userId, array $fallback, string $requestedBus = ''): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $student = $stmt->fetch() ?: $fallback;

    $buses = $pdo->query('SELECT bus_number FROM buses ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
    $selectedBus = trim($requestedBus);
    if ($selectedBus === '' || !in_array($selectedBus, $buses, true)) {
        $selectedBus = in_array($student['assigned_bus'] ?? '', $buses, true)
            ? $student['assigned_bus']
            : ($buses[0] ?? 'Gazipur-01');
    }

    $driverStmt = $pdo->prepare('SELECT * FROM drivers WHERE assigned_bus = ? LIMIT 1');
    $driverStmt->execute([$selectedBus]);
    $driver = $driverStmt->fetch() ?: null;

    $schedStmt = $pdo->prepare('SELECT * FROM schedules WHERE bus_number = ? LIMIT 1');
    $schedStmt->execute([$selectedBus]);
    $schedule = $schedStmt->fetch() ?: null;

    $routeStops = ['Mirpur 12', 'Agargaon', 'Mohakhali', 'Banani'];
    if ($schedule) {
        $routeStmt = $pdo->prepare('SELECT * FROM routes WHERE name = ? LIMIT 1');
        $routeStmt->execute([$schedule['route_name']]);
        $route = $routeStmt->fetch();
        if ($route && !empty($route['stops'])) {
            $routeStops = array_values(array_filter(array_map('trim', explode(',', $route['stops']))));
        }
    }
    $routeStops[] = 'AIUB Campus';
    $activeIndex  = min(2, max(0, count($routeStops) - 2));

    return [
        'student'     => $student,
        'buses'       => $buses,
        'selectedBus' => $selectedBus,
        'driver'      => $driver,
        'schedule'    => $schedule,
        'routeStops'  => $routeStops,
        'activeIndex' => $activeIndex,
        'eta'         => '18 mins',
    ];
}
