<?php
/**
 * Model: Student FeedbackSosModel (MVC — Model Layer for student/feedback-sos.html)
 */

function getStudentForSupport(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function getAvailableBusesForSupport(PDO $pdo): array
{
    return $pdo->query('SELECT bus_number FROM buses ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function getRecentStudentSubmissions(PDO $pdo, string $email): array
{
    $stmt = $pdo->prepare('SELECT * FROM feedback_sos WHERE submitted_by_email = ? ORDER BY id DESC LIMIT 5');
    $stmt->execute([$email]);
    return $stmt->fetchAll();
}

function submitEmergencySos(PDO $pdo, array $student, string $bus, string $location): int
{
    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$bus]);
    $busId = $bStmt->fetchColumn();

    $ins = $pdo->prepare(
        "INSERT INTO feedback_sos (user_id, bus_id, submitted_by_name, submitted_by_email, category, bus_number, location, description, status)
         VALUES (?, ?, ?, ?, 'SOS Emergency', ?, ?, ?, 'Urgent')"
    );
    $ins->execute([
        (int)$student['id'],
        $busId ? (int)$busId : null,
        $student['full_name'],
        $student['email'],
        $bus,
        $location,
        'Emergency SOS alert triggered from Student Panel near ' . $location . '.',
    ]);
    return (int)$pdo->lastInsertId();
}

function submitStudentFeedbackReport(PDO $pdo, array $student, string $category, string $bus, string $fullDesc): int
{
    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$bus]);
    $busId = $bStmt->fetchColumn();

    $ins = $pdo->prepare(
        "INSERT INTO feedback_sos (user_id, bus_id, submitted_by_name, submitted_by_email, category, bus_number, location, description, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'In Review')"
    );
    $ins->execute([
        (int)$student['id'],
        $busId ? (int)$busId : null,
        $student['full_name'],
        $student['email'],
        $category,
        $bus,
        $student['pickup_point'] ?: 'Campus Route',
        $fullDesc,
    ]);
    return (int)$pdo->lastInsertId();
}
