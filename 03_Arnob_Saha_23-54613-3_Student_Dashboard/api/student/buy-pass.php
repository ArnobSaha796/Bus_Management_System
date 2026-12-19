<?php
/**
 * JSON API Endpoint: api/student/buy-pass.php (JSON & API for student/buy-pass.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/BuyPassModel.php';

$user    = require_role('student', true);
$pdo     = db();
$student = getStudentForBuyPass($pdo, (int)$user['id'], $user);
$plans   = getStudentPassPlans();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response(['success' => true, 'plans' => $plans, 'assigned_bus' => $student['assigned_bus'] ?: 'Mirpur-01']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $planKey   = input_value('plan');
    $startDate = input_value('start_date');
    $method    = input_value('payment_method', 'bKash');
    $trxCode   = strtoupper(input_value('trx_id'));

    if (!validate_allowed($method, ['bKash', 'Nagad', 'SSLCommerz'])) {
        $method = 'bKash';
    }
    if (!isset($plans[$planKey]) || !validate_date($startDate) || !preg_match('/^[A-Z0-9-]{5,24}$/', $trxCode)) {
        json_response(['success' => false, 'message' => 'Choose a valid plan, date, and alphanumeric Transaction ID (5–24 chars).'], 422);
    }

    $plan     = $plans[$planKey];
    $passCode = purchaseStudentBusPass($pdo, $student, $plan, $startDate, $method, $trxCode);
    flash_set('success', $plan['label'] . ' purchase submitted for admin verification (' . $passCode . ').');

    json_response([
        'success'  => true,
        'passCode' => $passCode,
        'message'  => $plan['label'] . ' purchase submitted (' . $passCode . ').',
        'redirect' => 'my-pass.php',
    ], 201);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
