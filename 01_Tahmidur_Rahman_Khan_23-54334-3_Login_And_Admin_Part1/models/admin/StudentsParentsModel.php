<?php
/**
 * Model: Admin StudentsParentsModel (MVC — Model Layer for admin/students-parents.html)
 * Student & Linked Parent Account management in MySQL `users`.
 */

function getAllStudentAccounts(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM users WHERE role = 'student' ORDER BY id DESC")->fetchAll();
}

function getStudentAccountById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'student' LIMIT 1");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getAccountBusList(PDO $pdo): array
{
    return $pdo->query('SELECT bus_number FROM buses ORDER BY bus_number ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function approveStudentAccount(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("UPDATE users SET status = 'Approved' WHERE id = ? AND role = 'student'");
    $stmt->execute([$id]);
}

function createAdminStudentAccount(PDO $pdo, string $name, string $stuId, string $bus, string $pickup, string $parentName, string $parentPhone): int
{
    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$bus]);
    $busId = $bStmt->fetchColumn();

    $email = strtolower($stuId) . '@student.aiub.edu';
    $stmt = $pdo->prepare(
        "INSERT INTO users (
            role, full_name, student_id, email, phone, department,
            bus_id, assigned_bus, pickup_point, guardian_name, guardian_phone, password_hash, status
         ) VALUES ('student', ?, ?, ?, ?, 'Dept. of Computer Science', ?, ?, ?, ?, ?, ?, 'Approved')"
    );
    $stmt->execute([
        $name,
        $stuId,
        $email,
        $parentPhone,
        $busId ? (int)$busId : null,
        $bus,
        $pickup,
        $parentName,
        $parentPhone,
        password_hash('student123', PASSWORD_DEFAULT),
    ]);
    return (int)$pdo->lastInsertId();
}

function updateAdminStudentAccount(PDO $pdo, int $id, string $name, string $stuId, string $parentName, string $status): void
{
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, student_id = ?, guardian_name = ?, status = ? WHERE id = ? AND role = 'student'");
    $stmt->execute([$name, $stuId, $parentName, $status, $id]);
}

function deleteAdminStudentAccount(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    $stmt->execute([$id]);
}
