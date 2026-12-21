<?php
/**
 * Model: LoginModel (Shared Auth Entrypoint for Standalone Module Execution)
 * Configured for: Md. Shahriar Kabir Seium (23-55092-3) — Admin Dashboard Part 2 — Fleet & Scheduling
 * Allows signing in as Administrator and redirects into this folder's dashboard.
 */

function findUserForLogin(PDO $pdo, string $role, string $identifier): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE role = ?');
    $stmt->execute([$role]);
    $candidates = $stmt->fetchAll();

    $idLower = strtolower(trim($identifier));
    $idPhone = normalize_phone($identifier);

    foreach ($candidates as $user) {
        if ($role === 'student') {
            if (strtolower((string)$user['student_id']) === $idLower || strtolower($user['email']) === $idLower) {
                return $user;
            }
        } elseif ($role === 'parent') {
            $phoneMatch = ($idPhone !== '' && normalize_phone($user['phone']) === $idPhone);
            $emailMatch = (strtolower($user['email']) === $idLower);
            if ($phoneMatch || $emailMatch) {
                return $user;
            }
        } elseif ($role === 'admin') {
            if (
                strtolower($user['email']) === $idLower ||
                strtolower((string)$user['staff_id']) === $idLower ||
                strtolower((string)$user['username']) === $idLower
            ) {
                return $user;
            }
        }
    }

    return null;
}

function authenticateLoginRequest(PDO $pdo, array $input): array
{
    $role = $input['role'] ?? 'admin';
    if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
        $role = 'admin';
    }

    if ($role !== 'admin') {
        return [
            'success' => false,
            'message' => 'This folder contains Admin Dashboard Part 2 — Fleet & Scheduling (Md. Shahriar Kabir Seium (23-55092-3)). Please select Administrator to sign in here.',
        ];
    }

    $identifier      = trim((string)($input['identifier'] ?? ''));
    $password        = (string)($input['password'] ?? '');
    $linkedStudentId = trim((string)($input['linkedStudentId'] ?? ''));
    $adminPin        = trim((string)($input['adminPin'] ?? ''));
    $remember        = !empty($input['remember']);

    if (!validate_required($identifier) || !validate_required($password)) {
        return ['success' => false, 'message' => 'Please enter your account identifier and password.'];
    }
    if ($role === 'parent' && !validate_aiub_student_id($linkedStudentId)) {
        return ['success' => false, 'message' => 'Linked Student ID must follow format XX-XXXXX-X (e.g. 23-54334-3).'];
    }
    if ($role === 'admin' && !validate_pin($adminPin)) {
        return ['success' => false, 'message' => 'Transport Control Security PIN must be 4 numeric digits.'];
    }

    $matched = findUserForLogin($pdo, $role, $identifier);
    if (!$matched) {
        return ['success' => false, 'message' => 'No ' . ucfirst($role) . ' account found for "' . $identifier . '".'];
    }

    if ($role === 'parent' && (string)$matched['linked_student_id'] !== $linkedStudentId) {
        return ['success' => false, 'message' => 'The Linked Student ID does not match this guardian account.'];
    }
    if ($role === 'admin' && !password_verify($adminPin, (string)$matched['pin_hash'])) {
        return ['success' => false, 'message' => 'Invalid 4-digit Transport Control Security PIN.'];
    }
    if (!password_verify($password, (string)$matched['password_hash'])) {
        return ['success' => false, 'message' => 'Incorrect password. Please try again.'];
    }
    if ($matched['status'] === 'Pending Approval') {
        return ['success' => false, 'message' => 'Account for ' . $matched['full_name'] . ' is currently pending Administrator approval.'];
    }
    if ($matched['status'] === 'Deactivated') {
        return ['success' => false, 'message' => 'This transport account has been deactivated. Contact AIUB Transport Office.'];
    }

    login_user_session($matched);
    set_remember_me_cookie($pdo, (int)$matched['id'], $role, $identifier, $remember);

    return [
        'success'  => true,
        'message'  => 'Signed in successfully as ' . $matched['full_name'] . '.',
        'redirect' => '../admin/index.php',
        'role'     => $role,
    ];
}
