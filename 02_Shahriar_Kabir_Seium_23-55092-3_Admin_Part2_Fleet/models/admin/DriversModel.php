<?php
/**
 * Model: Admin DriversModel (MVC — Model Layer for admin/drivers.html)
 * CRUD operations on the MySQL `drivers` table using Prepared Statements.
 */

function getAllDrivers(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM drivers WHERE full_name LIKE ? OR license_number LIKE ? OR assigned_bus LIKE ? ORDER BY id ASC');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM drivers ORDER BY id ASC')->fetchAll();
}

function getDriverById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM drivers WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getBusNumberList(PDO $pdo): array
{
    return $pdo->query('SELECT bus_number FROM buses ORDER BY bus_number ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function findBusIdForDriver(PDO $pdo, string $busNumber): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $stmt->execute([$busNumber]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : null;
}

function createDriver(PDO $pdo, string $fullName, string $phone, string $license, string $assignedBus): int
{
    $busId = findBusIdForDriver($pdo, $assignedBus);
    $stmt = $pdo->prepare('INSERT INTO drivers (full_name, phone, license_number, bus_id, assigned_bus) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$fullName, $phone, $license, $busId, $assignedBus]);
    return (int)$pdo->lastInsertId();
}

function updateDriver(PDO $pdo, int $id, string $fullName, string $phone, string $license, string $assignedBus): void
{
    $busId = findBusIdForDriver($pdo, $assignedBus);
    $stmt = $pdo->prepare('UPDATE drivers SET full_name = ?, phone = ?, license_number = ?, bus_id = ?, assigned_bus = ? WHERE id = ?');
    $stmt->execute([$fullName, $phone, $license, $busId, $assignedBus, $id]);
}

function deleteDriver(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM drivers WHERE id = ?');
    $stmt->execute([$id]);
}
