<?php
/**
 * JSON API Endpoint: api/student/profile.php (JSON & API for student/profile.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/ProfileModel.php';

$user = require_role('student', true);
$pdo  = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = getStudentProfileData($pdo, (int)$user['id'], $user);
    unset($data['student']['password_hash'], $data['student']['pin_hash'], $data['student']['remember_token_hash']);
    json_response(['success' => true, 'data' => $data['student'], 'pickupOptions' => $data['pickupOptions']]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $fullName      = input_value('full_name');
    $email         = strtolower(input_value('email'));
    $phone         = input_value('phone');
    $pickup        = input_value('pickup_point');
    $guardianPhone = input_value('guardian_phone');

    if (!validate_min_length($fullName, 3) || !validate_email_format($email)) {
        json_response(['success' => false, 'message' => 'Enter a valid full name (min 3 chars) and email address.'], 422);
    }
    if (!validate_bd_phone($phone)) {
        json_response(['success' => false, 'message' => 'Enter a valid Bangladesh mobile number for your student contact.'], 422);
    }
    if ($guardianPhone !== '' && !validate_bd_phone($guardianPhone)) {
        json_response(['success' => false, 'message' => 'Linked Guardian contact must be a valid Bangladesh mobile number.'], 422);
    }

    updateStudentProfileRecord($pdo, (int)$user['id'], $fullName, $email, $phone, $pickup, $guardianPhone);
    $_SESSION['user']['name']  = $fullName;
    $_SESSION['user']['email'] = $email;

    json_response([
        'success' => true,
        'message' => 'Profile and pickup settings saved successfully.',
        'name'    => $fullName,
        'email'   => $email,
    ]);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
