<?php
/**
 * Model: Admin PendingPassesModel (MVC — Model Layer for admin/pending-passes.html)
 * Payment verification, pass approval, and CRUD on MySQL `bus_passes`.
 */

function getAllBusPasses(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM bus_passes ORDER BY id DESC')->fetchAll();
}

function getBusPassById(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM bus_passes WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function getPassBusList(PDO $pdo): array
{
    return $pdo->query('SELECT bus_number FROM buses ORDER BY bus_number ASC')->fetchAll(PDO::FETCH_COLUMN);
}

function approveBusPass(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare("UPDATE bus_passes SET status = 'Approved', payment_verified = 1 WHERE id = ?");
    $stmt->execute([$id]);
}

function verifyPassPayment(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('UPDATE bus_passes SET payment_verified = 1 WHERE id = ?');
    $stmt->execute([$id]);
}

function createPassRequest(PDO $pdo, string $email, string $passType, string $bus, string $trx, string $status): int
{
    $uStmt = $pdo->prepare("SELECT id, student_id, full_name FROM users WHERE LOWER(email) = ? LIMIT 1");
    $uStmt->execute([strtolower($email)]);
    $stu = $uStmt->fetch();

    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$bus]);
    $busId = $bStmt->fetchColumn();

    $price = str_contains($passType, 'Morning') ? '1,400 BDT' : '2,200 BDT';
    $stuName = $stu['full_name'] ?? explode('@', $email)[0];
    $stuId = $stu['student_id'] ?? null;
    $userId = isset($stu['id']) ? (int)$stu['id'] : null;
    $passCode = 'AIUB-PASS-' . date('Y') . '-' . random_int(1000, 9999);

    $stmt = $pdo->prepare(
        'INSERT INTO bus_passes (
            pass_code, user_id, student_id, student_email, student_name,
            bus_id, bus_number, pass_type, valid_from, valid_until,
            trx_id, price, status, payment_verified
         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $passCode,
        $userId,
        $stuId,
        strtolower($email),
        $stuName,
        $busId ? (int)$busId : null,
        $bus,
        $passType,
        date('d M Y'),
        date('d M Y', strtotime('+30 days')),
        $trx,
        $price,
        $status,
        $status === 'Approved' ? 1 : 0,
    ]);
    return (int)$pdo->lastInsertId();
}

function updatePassRequest(PDO $pdo, int $id, string $email, string $passType, string $price, int $verified, string $status): void
{
    $stmt = $pdo->prepare('UPDATE bus_passes SET student_email = ?, pass_type = ?, price = ?, payment_verified = ?, status = ? WHERE id = ?');
    $stmt->execute([strtolower($email), $passType, $price, $verified, $status, $id]);
}

function deletePassRequest(PDO $pdo, int $id): void
{
    $stmt = $pdo->prepare('DELETE FROM bus_passes WHERE id = ?');
    $stmt->execute([$id]);
}
