<?php
/**
 * Controller: Student ProfileController (MVC — Controller Layer for student/profile.html)
 * Validates student full name, email, BD phone numbers, and preferred pickup point in PHP.
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/student/ProfileModel.php';

$user = require_role('student');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullName      = clean_input($_POST['full_name'] ?? '');
    $email         = strtolower(clean_input($_POST['email'] ?? ''));
    $phone         = clean_input($_POST['phone'] ?? '');
    $pickup        = clean_input($_POST['pickup_point'] ?? '');
    $guardianPhone = clean_input($_POST['guardian_phone'] ?? '');

    if (!validate_min_length($fullName, 3) || !validate_email_format($email)) {
        flash_set('error', 'Please enter a valid full name (min 3 characters) and email address.');
    } elseif (!validate_bd_phone($phone)) {
        flash_set('error', 'Please enter a valid Bangladesh mobile number for your student contact.');
    } elseif ($guardianPhone !== '' && !validate_bd_phone($guardianPhone)) {
        flash_set('error', 'Linked Guardian contact must be a valid Bangladesh mobile number.');
    } else {
        updateStudentProfileRecord($pdo, (int)$user['id'], $fullName, $email, $phone, $pickup, $guardianPhone);
        $_SESSION['user']['name']  = $fullName;
        $_SESSION['user']['email'] = $email;
        flash_set('success', 'Profile and pickup settings saved successfully.');
    }
    redirect('profile.php');
}

$profileData   = getStudentProfileData($pdo, (int)$user['id'], $user);
$student       = $profileData['student'];
$pickupOptions = $profileData['pickupOptions'];
$flash         = flash_get();

require __DIR__ . '/../../views/student/profile.view.php';
