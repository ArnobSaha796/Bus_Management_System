<?php
/**
 * Model: Admin BusesModel (MVC — Model Layer for admin/buses.html)
 * CRUD operations on the MySQL `buses` table using Prepared Statements.
 */

function getAllBuses(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM buses WHERE bus_number LIKE ? OR plate_number LIKE ? OR status LIKE ? ORDER BY id ASC');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM buses ORDER BY id ASC')->fetchAll();
}

function getBusById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM buses WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function createBus(PDO $pdo, string $busNumber, string $plateNumber, int $seats, string $status): int
{
    $stmt = $pdo->prepare('INSERT INTO buses (bus_number, plate_number, seat_capacity, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([$busNumber, $plateNumber, $seats, $status]);
    return (int)$pdo->lastInsertId();
}

function updateBus(PDO $pdo, int $id, string $busNumber, string $plateNumber, int $seats, string $status): void
{
    $stmt = $pdo->prepare('UPDATE buses SET bus_number = ?, plate_number = ?, seat_capacity = ?, status = ? WHERE id = ?');
    $stmt->execute([$busNumber, $plateNumber, $seats, $status, $id]);
}

function deleteBus(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM buses WHERE id = ?');
    $stmt->execute([$id]);
}
