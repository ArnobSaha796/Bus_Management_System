<?php
/**
 * Model: Student ProfileModel (MVC — Model Layer for student/profile.html)
 */

function getStudentProfileData(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    $student = $stmt->fetch() ?: $fallback;

    $pickupOptions = $pdo->query('SELECT name FROM pickup_points ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
    if (!empty($student['pickup_point']) && !in_array($student['pickup_point'], $pickupOptions, true)) {
        array_unshift($pickupOptions, $student['pickup_point']);
    }

    return [
        'student'       => $student,
        'pickupOptions' => $pickupOptions,
    ];
}

function updateStudentProfileRecord(PDO $pdo, int $userId, string $fullName, string $email, string $phone, string $pickup, string $guardianPhone): void
{
    $upd = $pdo->prepare('UPDATE users SET full_name = ?, email = ?, phone = ?, pickup_point = ?, guardian_phone = ? WHERE id = ?');
    $upd->execute([$fullName, strtolower($email), $phone, $pickup, $guardianPhone, $userId]);
}
