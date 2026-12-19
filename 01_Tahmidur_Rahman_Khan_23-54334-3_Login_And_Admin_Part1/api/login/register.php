<?php
/**
 * JSON API Endpoint: api/login/register.php (JSON & API Feature for register.html)
 * GET  ?check_student_id=XX-XXXXX-X -> Live AJAX lookup for Student ID availability / Parent linking
 * POST                              -> Validates & creates user via RegisterModel, returns JSON
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/login/RegisterModel.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $checkId = clean_input($_GET['check_student_id'] ?? '');
    if ($checkId === '') {
        json_response(['success' => false, 'message' => 'Provide check_student_id query parameter.'], 400);
    }
    if (!validate_aiub_student_id($checkId)) {
        json_response(['success' => true, 'validFormat' => false, 'exists' => false]);
    }
    $student = findStudentByAiubId($pdo, $checkId);
    json_response([
        'success'     => true,
        'validFormat' => true,
        'exists'      => $student !== null,
        'student'     => $student ? [
            'student_id'   => $student['student_id'],
            'full_name'    => $student['full_name'],
            'assigned_bus' => $student['assigned_bus'],
            'pickup_point' => $student['pickup_point'],
            'status'       => $student['status'],
        ] : null,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $payload = array_merge($_POST, read_json_input());
    $result = processRegistrationRequest($pdo, $payload);
    json_response($result, $result['success'] ? 201 : 422);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
