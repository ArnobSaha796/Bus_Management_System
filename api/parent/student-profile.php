<?php
/**
 * JSON API Endpoint: api/parent/student-profile.php (JSON & API for parent/student-profile.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/StudentProfileModel.php';

$user = require_role('parent', true);
$data = getParentStudentProfileCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
