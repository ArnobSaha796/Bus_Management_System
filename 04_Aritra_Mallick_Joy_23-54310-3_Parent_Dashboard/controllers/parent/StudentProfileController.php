<?php
/**
 * Controller: Parent StudentProfileController (MVC — Controller Layer for parent/student-profile.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/StudentProfileModel.php';

$user       = require_role('parent');
$data       = getParentStudentProfileCard(db(), $user);
$parent     = $data['parent'];
$student    = $data['student'];
$pass       = $data['pass'];
$passActive = $pass && $pass['status'] === 'Approved';

require __DIR__ . '/../../views/parent/student-profile.view.php';
