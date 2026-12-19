<?php
/**
 * JSON API Endpoint: api/login/login.php (JSON & API Feature for login.html)
 * GET  -> Returns active session / last remembered role cookie metadata as JSON
 * POST -> Validates credentials via LoginModel, starts Session & Cookie, returns JSON
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/login/LoginModel.php';

$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    json_response([
        'success'       => true,
        'authenticated' => !empty($_SESSION['user']['id']),
        'role'          => $_SESSION['user']['role'] ?? ($_COOKIE['bms_last_role'] ?? 'student'),
        'lastId'        => $_COOKIE['bms_last_id'] ?? '',
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(true);
    $payload = array_merge($_POST, read_json_input());
    $result = authenticateLoginRequest($pdo, $payload);
    json_response($result, $result['success'] ? 200 : 422);
}

json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
