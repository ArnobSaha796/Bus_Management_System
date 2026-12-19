<?php
/**
 * Model: Admin PickupPointsModel (MVC — Model Layer for admin/pickup-points.html)
 * CRUD operations on the MySQL `pickup_points` table using Prepared Statements.
 */

function getAllPickupPoints(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM pickup_points WHERE name LIKE ? OR description LIKE ? OR route_name LIKE ? ORDER BY id ASC');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM pickup_points ORDER BY id ASC')->fetchAll();
}

function getPickupPointById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM pickup_points WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getRouteNamesList(PDO $pdo): array
{
    return $pdo->query('SELECT name FROM routes ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function findRouteIdByName(PDO $pdo, string $routeName): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM routes WHERE name = ? LIMIT 1');
    $stmt->execute([$routeName]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : null;
}

function createPickupPoint(PDO $pdo, string $name, string $desc, string $routeName): int
{
    $routeId = findRouteIdByName($pdo, $routeName);
    $stmt = $pdo->prepare('INSERT INTO pickup_points (name, description, route_id, route_name) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $desc, $routeId, $routeName]);
    return (int)$pdo->lastInsertId();
}

function updatePickupPoint(PDO $pdo, int $id, string $name, string $desc, string $routeName): void
{
    $routeId = findRouteIdByName($pdo, $routeName);
    $stmt = $pdo->prepare('UPDATE pickup_points SET name = ?, description = ?, route_id = ?, route_name = ? WHERE id = ?');
    $stmt->execute([$name, $desc, $routeId, $routeName, $id]);
}

function deletePickupPoint(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM pickup_points WHERE id = ?');
    $stmt->execute([$id]);
}
