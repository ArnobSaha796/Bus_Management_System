<?php
/**
 * Model: Admin FeedbackSosModel (MVC — Model Layer for admin/feedback-sos.html)
 * Feedback, transport complaints, and emergency SOS management in MySQL `feedback_sos`.
 */

function getAllFeedbackIssues(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM feedback_sos ORDER BY id DESC')->fetchAll();
}

function getFeedbackIssueById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM feedback_sos WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getFeedbackBusList(PDO $pdo): array
{
    return $pdo->query('SELECT bus_number FROM buses ORDER BY bus_number ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function resolveFeedbackIssue(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare(
        "UPDATE feedback_sos
         SET status = 'Resolved',
             resolution_note = COALESCE(NULLIF(resolution_note, ''), 'Resolved by Transport Administrator.')
         WHERE id = ?"
    );
    $stmt->execute([$id]);
}

function createFeedbackIssue(PDO $pdo, string $byInput, string $category, string $bus, string $location, string $desc): int
{
    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$bus]);
    $busId = $bStmt->fetchColumn();

    $uStmt = $pdo->prepare('SELECT id, full_name, email FROM users WHERE LOWER(email) = ? OR LOWER(full_name) = ? LIMIT 1');
    $uStmt->execute([strtolower($byInput), strtolower($byInput)]);
    $matchedUser = $uStmt->fetch();

    $userId = isset($matchedUser['id']) ? (int)$matchedUser['id'] : null;
    $name = $matchedUser['full_name'] ?? (explode('@', $byInput)[0] ?: $byInput);
    $email = $matchedUser['email'] ?? $byInput;
    $status = $category === 'SOS Emergency' ? 'Urgent' : 'In Review';

    $stmt = $pdo->prepare(
        'INSERT INTO feedback_sos (user_id, bus_id, submitted_by_name, submitted_by_email, category, bus_number, location, description, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $busId ? (int)$busId : null, $name, $email, $category, $bus, $location, $desc, $status]);
    return (int)$pdo->lastInsertId();
}

function updateFeedbackIssue(PDO $pdo, int $id, string $category, string $status, string $note): void
{
    $stmt = $pdo->prepare('UPDATE feedback_sos SET category = ?, status = ?, resolution_note = ? WHERE id = ?');
    $stmt->execute([$category, $status, $note, $id]);
}

function deleteFeedbackIssue(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM feedback_sos WHERE id = ?');
    $stmt->execute([$id]);
}
