<?php
/**
 * Model: Admin SchedulesModel (MVC — Model Layer for admin/schedules.html)
 * CRUD operations on the MySQL `schedules` table using Prepared Statements.
 */

function getAllSchedules(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM schedules WHERE bus_number LIKE ? OR route_name LIKE ? OR departure_time LIKE ? ORDER BY id ASC');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM schedules ORDER BY id ASC')->fetchAll();
}

function getScheduleById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM schedules WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getScheduleFormLists(PDO $pdo): array
{
    return [
        'buses'  => $pdo->query('SELECT bus_number FROM buses ORDER BY bus_number ASC')->fetchAll(PDO::FETCH_COLUMN),
        'routes' => $pdo->query('SELECT name FROM routes ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN),
    ];
}

function resolveScheduleForeignKeys(PDO $pdo, string $busNumber, string $routeName): array
{
    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$busNumber]);
    $busId = $bStmt->fetchColumn();

    $rStmt = $pdo->prepare('SELECT id FROM routes WHERE name = ? LIMIT 1');
    $rStmt->execute([$routeName]);
    $routeId = $rStmt->fetchColumn();

    return [
        'bus_id'   => $busId ? (int)$busId : null,
        'route_id' => $routeId ? (int)$routeId : null,
    ];
}

function createSchedule(PDO $pdo, string $days, string $time, string $bus, string $route): int
{
    $fks = resolveScheduleForeignKeys($pdo, $bus, $route);
    $stmt = $pdo->prepare('INSERT INTO schedules (days_of_week, departure_time, bus_id, bus_number, route_id, route_name) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$days, $time, $fks['bus_id'], $bus, $fks['route_id'], $route]);
    return (int)$pdo->lastInsertId();
}

function updateSchedule(PDO $pdo, int $id, string $days, string $time, string $bus, string $route): void
{
    $fks = resolveScheduleForeignKeys($pdo, $bus, $route);
    $stmt = $pdo->prepare('UPDATE schedules SET days_of_week = ?, departure_time = ?, bus_id = ?, bus_number = ?, route_id = ?, route_name = ? WHERE id = ?');
    $stmt->execute([$days, $time, $fks['bus_id'], $bus, $fks['route_id'], $route, $id]);
}

function deleteSchedule(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM schedules WHERE id = ?');
    $stmt->execute([$id]);
}
