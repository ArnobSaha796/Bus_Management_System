<?php
/**
 * JSON API Endpoint: api/parent/student-profile.php (JSON & API for parent/student-profile.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/StudentProfileModel.php';

$user = require_role('parent', true);
$data = getParentStudentProfileCard(db(), $user);

json_response([
    'success' => true,
    'data'    => $data,
]);
