<?php
/**
 * Model: Student MyPassModel (MVC — Model Layer for student/my-pass.html)
 */

function getStudentForPass(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function getLatestStudentPass(PDO $pdo, array $student): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM bus_passes WHERE student_id = ? OR student_email = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$student['student_id'] ?? '', $student['email']]);
    $row = $stmt->fetch();
    return $row ?: null;
}
