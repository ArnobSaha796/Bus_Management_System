<?php
/**
 * Model: Admin RoutesModel (MVC — Model Layer for admin/routes.html)
 * CRUD operations on the MySQL `routes` table using Prepared Statements.
 */

function getAllRoutes(PDO $pdo, string $search = ''): array
{
    if ($search !== '') {
        $like = '%' . $search . '%';
        $stmt = $pdo->prepare('SELECT * FROM routes WHERE name LIKE ? OR start_point LIKE ? OR stops LIKE ? ORDER BY id ASC');
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }
    return $pdo->query('SELECT * FROM routes ORDER BY id ASC')->fetchAll();
}

function getRouteById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM routes WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function createRoute(PDO $pdo, string $name, string $start, string $end, string $stops): int
{
    $code = 'RT-' . str_pad((string)random_int(10, 99), 2, '0', STR_PAD_LEFT);
    $stmt = $pdo->prepare('INSERT INTO routes (route_code, name, start_point, end_point, stops) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$code, $name, $start, $end, $stops]);
    return (int)$pdo->lastInsertId();
}

function updateRoute(PDO $pdo, int $id, string $name, string $start, string $end, string $stops): void
{
    $stmt = $pdo->prepare('UPDATE routes SET name = ?, start_point = ?, end_point = ?, stops = ? WHERE id = ?');
    $stmt->execute([$name, $start, $end, $stops, $id]);
}

function deleteRoute(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM routes WHERE id = ?');
    $stmt->execute([$id]);
}
