<?php
/**
 * Controller: Parent StudentProfileController (MVC — Controller Layer for parent/student-profile.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/StudentProfileModel.php';

$user       = require_role('parent');
$data       = getParentStudentProfileCard(db(), $user);
$parent     = $data['parent'];
$student    = $data['student'];
$pass       = $data['pass'];
$passActive = $pass && $pass['status'] === 'Approved';

require __DIR__ . '/../../views/parent/student-profile.view.php';
