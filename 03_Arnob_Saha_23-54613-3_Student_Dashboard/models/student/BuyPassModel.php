<?php
/**
 * Model: Student BuyPassModel (MVC — Model Layer for student/buy-pass.html)
 */

function getStudentPassPlans(): array
{
    return [
        'daily'    => ['label' => 'Daily Pass',             'price' => '50 BDT',    'days' => 0],
        'monthly'  => ['label' => 'Monthly Pass (Two-Way)', 'price' => '1,200 BDT', 'days' => 30],
        'semester' => ['label' => 'Semester Pass',          'price' => '4,000 BDT', 'days' => 120],
    ];
}

function getStudentForBuyPass(PDO $pdo, int $userId, array $fallback): array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: $fallback;
}

function purchaseStudentBusPass(PDO $pdo, array $student, array $plan, string $startDate, string $method, string $trxCode): string
{
    $ts         = strtotime($startDate) ?: time();
    $validFrom  = date('d M Y', $ts);
    $validUntil = date('d M Y', strtotime('+' . $plan['days'] . ' days', $ts));
    $passCode   = 'AIUB-PASS-' . date('Y') . '-' . random_int(1000, 9999);
    $trxSummary = $method . ' (' . $trxCode . ')';
    $busNumber  = $student['assigned_bus'] ?: 'Mirpur-01';

    $bStmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $bStmt->execute([$busNumber]);
    $busId = $bStmt->fetchColumn();

    $ins = $pdo->prepare(
        "INSERT INTO bus_passes (
            pass_code, user_id, student_id, student_email, student_name,
            bus_id, bus_number, pass_type, valid_from, valid_until,
            trx_id, price, status, payment_verified
         ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 1)"
    );
    $ins->execute([
        $passCode,
        (int)$student['id'],
        $student['student_id'] ?: null,
        $student['email'],
        $student['full_name'],
        $busId ? (int)$busId : null,
        $busNumber,
        $plan['label'],
        $validFrom,
        $validUntil,
        $trxSummary,
        $plan['price'],
    ]);

    return $passCode;
}
