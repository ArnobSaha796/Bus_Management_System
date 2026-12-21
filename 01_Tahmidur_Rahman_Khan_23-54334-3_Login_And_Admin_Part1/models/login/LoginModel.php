<?php
/**
 * Model: LoginModel (MVC — Model Layer for login.html)
 * Owner: Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)
 * Queries the MySQL `users` table using PDO Prepared Statements.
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

function resolvePostLoginRedirect(string $role): string
{
    if ($role === 'admin') {
        return '../admin/index.php';
    }
    if ($role === 'student') {
        $sibling = __DIR__ . '/../../../03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php';
        if (file_exists($sibling)) {
            return '../../03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php';
        }
        return 'login.php?role=student&signed_in=1';
    }
    if ($role === 'parent') {
        $sibling = __DIR__ . '/../../../04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php';
        if (file_exists($sibling)) {
            return '../../04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php';
        }
        return 'login.php?role=parent&signed_in=1';
    }
    return 'login.php';
}

/**
 * Shared Login Validation & Authentication service used by both
 * LoginController.php (standard form POST) and api/login/login.php (AJAX JSON).
 */
function authenticateLoginRequest(PDO $pdo, array $input): array
{
    $role = $input['role'] ?? 'student';
    if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
        $role = 'student';
    }

    $identifier      = trim((string)($input['identifier'] ?? ''));
    $password        = (string)($input['password'] ?? '');
    $linkedStudentId = trim((string)($input['linkedStudentId'] ?? ''));
    $adminPin        = trim((string)($input['adminPin'] ?? ''));
    $remember        = !empty($input['remember']);

    // 1. PHP Server-Side Validation
    if (!validate_required($identifier) || !validate_required($password)) {
        return ['success' => false, 'message' => 'Please enter your account identifier and password.'];
    }
    if ($role === 'parent' && !validate_aiub_student_id($linkedStudentId)) {
        return ['success' => false, 'message' => 'Linked Student ID must follow format XX-XXXXX-X (e.g. 23-54334-3).'];
    }
    if ($role === 'admin' && !validate_pin($adminPin)) {
        return ['success' => false, 'message' => 'Transport Control Security PIN must be 4 numeric digits.'];
    }

    // 2. Lookup User in MySQL via Model
    $matched = findUserForLogin($pdo, $role, $identifier);
    if (!$matched) {
        return ['success' => false, 'message' => 'No ' . ucfirst($role) . ' account found for "' . $identifier . '".'];
    }

    // 3. Role-specific & Password Hash checks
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

    // 4. Start Session & Set Remember-Me Cookie
    login_user_session($matched);
    set_remember_me_cookie($pdo, (int)$matched['id'], $role, $identifier, $remember);

    return [
        'success'  => true,
        'message'  => 'Signed in successfully as ' . $matched['full_name'] . '.',
        'redirect' => resolvePostLoginRedirect($role),
        'role'     => $role,
    ];
}
