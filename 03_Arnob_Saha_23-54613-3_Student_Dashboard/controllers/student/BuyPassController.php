<?php
/**
 * Controller: Student BuyPassController (MVC — Controller Layer for student/buy-pass.html)
 * Validates pass plan, start date, payment method, and Transaction ID in PHP.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/BuyPassModel.php';

$user = require_role('student');
$pdo = db();

$student = getStudentForBuyPass($pdo, (int)$user['id'], $user);
$plans   = getStudentPassPlans();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $planKey   = clean_input($_POST['plan'] ?? '');
    $startDate = clean_input($_POST['start_date'] ?? '');
    $method    = clean_input($_POST['payment_method'] ?? 'bKash');
    $trxCode   = strtoupper(clean_input($_POST['trx_id'] ?? ''));

    if (!validate_allowed($method, ['bKash', 'Nagad', 'SSLCommerz'])) {
        $method = 'bKash';
    }

    if (!isset($plans[$planKey]) || !validate_date($startDate) || !preg_match('/^[A-Z0-9-]{5,24}$/', $trxCode)) {
        flash_set('error', 'Please choose a valid pass plan, valid start date, and an alphanumeric Transaction ID (5–24 chars).');
        redirect('buy-pass.php');
    }

    $plan     = $plans[$planKey];
    $passCode = purchaseStudentBusPass($pdo, $student, $plan, $startDate, $method, $trxCode);

    flash_set('success', $plan['label'] . ' purchase submitted for admin verification (' . $passCode . ').');
    redirect('my-pass.php');
}

$today = date('Y-m-d');
$flash = flash_get();

require __DIR__ . '/../../views/student/buy-pass.view.php';
