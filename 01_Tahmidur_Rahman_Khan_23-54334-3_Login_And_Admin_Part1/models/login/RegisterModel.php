<?php
/**
 * Model: RegisterModel (MVC — Model Layer for register.html)
 * Handles duplicate checks, linked student lookups, and account creation in MySQL.
 */

function findStudentByAiubId(PDO $pdo, string $studentId): ?array
{
    $stmt = $pdo->prepare("SELECT id, full_name, student_id, email, assigned_bus, pickup_point, status FROM users WHERE role = 'student' AND student_id = ? LIMIT 1");
    $stmt->execute([trim($studentId)]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function studentAccountExists(PDO $pdo, string $studentId, string $email): bool
{
    $stmt = $pdo->prepare('SELECT id FROM users WHERE student_id = ? OR LOWER(email) = ? LIMIT 1');
    $stmt->execute([$studentId, strtolower($email)]);
    return (bool)$stmt->fetch();
}

function parentAccountExists(PDO $pdo, string $mobile, string $email): bool
{
    $stmt = $pdo->prepare("SELECT phone, email FROM users WHERE role = 'parent'");
    $stmt->execute();
    $normMobile = normalize_phone($mobile);
    $lowerEmail = strtolower($email);

    foreach ($stmt->fetchAll() as $row) {
        if (normalize_phone($row['phone']) === $normMobile || strtolower($row['email']) === $lowerEmail) {
            return true;
        }
    }
    return false;
}

function adminAccountExists(PDO $pdo, string $staffId, string $email): bool
{
    $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' AND (staff_id = ? OR LOWER(email) = ?) LIMIT 1");
    $stmt->execute([$staffId, strtolower($email)]);
    return (bool)$stmt->fetch();
}

function resolveBusId(PDO $pdo, string $busNumber): ?int
{
    $stmt = $pdo->prepare('SELECT id FROM buses WHERE bus_number = ? LIMIT 1');
    $stmt->execute([$busNumber]);
    $id = $stmt->fetchColumn();
    return $id ? (int)$id : null;
}

function createStudentAccount(PDO $pdo, array $data): int
{
    $busId = resolveBusId($pdo, $data['assigned_bus']);
    $stmt = $pdo->prepare(
        "INSERT INTO users (
            role, full_name, student_id, email, phone, department, blood_group,
            bus_id, assigned_bus, pickup_point, default_shift,
            guardian_name, guardian_phone, password_hash, status
         ) VALUES ('student', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending Approval')"
    );
    $stmt->execute([
        $data['full_name'],
        $data['student_id'],
        $data['email'],
        $data['phone'],
        $data['department'],
        $data['blood_group'],
        $busId,
        $data['assigned_bus'],
        $data['pickup_point'],
        $data['default_shift'],
        $data['guardian_name'],
        $data['guardian_phone'],
        password_hash($data['password'], PASSWORD_DEFAULT),
    ]);
    return (int)$pdo->lastInsertId();
}

function createParentAccount(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare(
        "INSERT INTO users (
            role, full_name, email, phone, relationship,
            linked_student_id, linked_student_name, address, password_hash, status
         ) VALUES ('parent', ?, ?, ?, ?, ?, ?, ?, ?, 'Approved')"
    );
    $stmt->execute([
        $data['full_name'],
        $data['email'],
        $data['phone'],
        $data['relationship'],
        $data['linked_student_id'],
        $data['linked_student_name'],
        $data['address'],
        password_hash($data['password'], PASSWORD_DEFAULT),
    ]);
    $newId = (int)$pdo->lastInsertId();

    // Sync guardian contact onto the linked student record if present
    $sync = $pdo->prepare("UPDATE users SET guardian_name = ?, guardian_phone = ? WHERE role = 'student' AND student_id = ?");
    $sync->execute([$data['full_name'], $data['phone'], $data['linked_student_id']]);

    return $newId;
}

function createAdminAccount(PDO $pdo, array $data): int
{
    $stmt = $pdo->prepare(
        "INSERT INTO users (
            role, full_name, staff_id, email, phone,
            designation, operations_hub, pin_hash, password_hash, status
         ) VALUES ('admin', ?, ?, ?, ?, ?, ?, ?, ?, 'Approved')"
    );
    $stmt->execute([
        $data['full_name'],
        $data['staff_id'],
        $data['email'],
        $data['phone'],
        $data['designation'],
        $data['operations_hub'],
        password_hash($data['pin'], PASSWORD_DEFAULT),
        password_hash($data['password'], PASSWORD_DEFAULT),
    ]);
    return (int)$pdo->lastInsertId();
}

/**
 * Shared Registration Validation & Insert Service for RegisterController & api/login/register.php.
 */
function processRegistrationRequest(PDO $pdo, array $input): array
{
    $role = $input['reg_role'] ?? 'student';
    if (!validate_allowed($role, ['student', 'parent', 'admin'])) {
        $role = 'student';
    }

    $facultyLabels = [
        'FST-CSE' => 'Dept. of Computer Science',
        'FE-EEE'  => 'Dept. of Electrical & Electronic Engineering',
        'FBA-BBA' => 'Faculty of Business Administration',
        'FASS'    => 'Faculty of Arts & Social Sciences',
    ];

    $routeMapping = [
        'R-01' => ['bus' => 'Gazipur-01',   'pickup' => 'Uttara House Building'],
        'R-02' => ['bus' => 'Mirpur-01',    'pickup' => 'Mirpur-10 Roundabout'],
        'R-03' => ['bus' => 'Dhanmondi-02', 'pickup' => 'Dhanmondi 27 / Asad Gate'],
        'R-04' => ['bus' => 'Mirpur-02',    'pickup' => 'Banani Chairman Bari'],
        'R-05' => ['bus' => 'Gazipur-02',   'pickup' => 'Bashundhara Gate'],
        'R-06' => ['bus' => 'Jatrabari-01', 'pickup' => 'Badda / Rampura TV Center'],
        'R-07' => ['bus' => 'Jatrabari-02', 'pickup' => 'Motijheel / Khilgaon Flyover'],
    ];

    if ($role === 'student') {
        $studentId     = clean_input($input['studentId'] ?? '');
        $fullName      = clean_input($input['fullName'] ?? '');
        $email         = strtolower(clean_input($input['email'] ?? ''));
        $phone         = clean_input($input['studentPhone'] ?? '');
        $faculty       = clean_input($input['faculty'] ?? 'FST-CSE');
        $bloodGroup    = clean_input($input['bloodGroup'] ?? 'O+');
        $pickupCode    = clean_input($input['pickupPoint'] ?? 'R-01');
        $shift         = clean_input($input['shift'] ?? '07:15 AM');
        $guardianName  = clean_input($input['guardianName'] ?? '');
        $guardianPhone = clean_input($input['guardianPhone'] ?? '');
        $password      = (string)($input['password'] ?? '');
        $confirm       = (string)($input['confirmPassword'] ?? '');

        if (!validate_aiub_student_id($studentId)) {
            return ['success' => false, 'role' => $role, 'message' => 'AIUB Student ID must follow format XX-XXXXX-X (e.g. 23-54334-3).'];
        }
        if (!validate_min_length($fullName, 3)) {
            return ['success' => false, 'role' => $role, 'message' => 'Full Official Name must be at least 3 characters.'];
        }
        if (!validate_student_email($email)) {
            return ['success' => false, 'role' => $role, 'message' => 'Please enter a valid AIUB student email (@student.aiub.edu).'];
        }
        if (!validate_bd_phone($phone)) {
            return ['success' => false, 'role' => $role, 'message' => 'Enter a valid Bangladesh mobile number (e.g. 01711-543343).'];
        }
        if (!validate_min_length($guardianName, 3) || !validate_bd_phone($guardianPhone)) {
            return ['success' => false, 'role' => $role, 'message' => 'Please enter a valid Guardian name and Bangladesh mobile number.'];
        }
        if (strlen($password) < 6 || $password !== $confirm) {
            return ['success' => false, 'role' => $role, 'message' => 'Passwords must match and be at least 6 characters long.'];
        }
        if (studentAccountExists($pdo, $studentId, $email)) {
            return ['success' => false, 'role' => $role, 'message' => 'A student account with ID "' . $studentId . '" or that email already exists.'];
        }

        $meta = $routeMapping[$pickupCode] ?? ['bus' => 'Mirpur-01', 'pickup' => 'Mirpur 12 Metro Station'];
        createStudentAccount($pdo, [
            'full_name'      => $fullName,
            'student_id'     => $studentId,
            'email'          => $email,
            'phone'          => $phone,
            'department'     => $facultyLabels[$faculty] ?? 'Dept. of Computer Science',
            'blood_group'    => validate_allowed($bloodGroup, ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']) ? $bloodGroup : 'O+',
            'assigned_bus'   => $meta['bus'],
            'pickup_point'   => $meta['pickup'],
            'default_shift'  => $shift,
            'guardian_name'  => $guardianName,
            'guardian_phone' => $guardianPhone,
            'password'       => $password,
        ]);

        return [
            'success' => true,
            'role'    => $role,
            'message' => 'Student registration submitted for ' . $fullName . ' (' . $studentId . '). Your account is awaiting Administrator approval.',
        ];
    }

    if ($role === 'parent') {
        $guardianName = clean_input($input['guardianFullName'] ?? '');
        $relationship = clean_input($input['relationship'] ?? 'Father');
        $mobile       = clean_input($input['guardianMobile'] ?? '');
        $email        = strtolower(clean_input($input['guardianEmail'] ?? ''));
        $linkedId     = clean_input($input['linkedStudentId'] ?? '');
        $linkedName   = clean_input($input['linkedStudentName'] ?? '');
        $address      = clean_input($input['residentialAddress'] ?? '');
        $password     = (string)($input['password'] ?? '');
        $confirm      = (string)($input['confirmPassword'] ?? '');

        if (!validate_min_length($guardianName, 3)) {
            return ['success' => false, 'role' => $role, 'message' => 'Parent / Guardian Full Name must be at least 3 characters.'];
        }
        if (!validate_bd_phone($mobile)) {
            return ['success' => false, 'role' => $role, 'message' => 'Enter a valid Guardian mobile number (e.g. 01711-543343).'];
        }
        if (!validate_email_format($email)) {
            return ['success' => false, 'role' => $role, 'message' => 'Please enter a valid Guardian email address.'];
        }
        if (!validate_aiub_student_id($linkedId)) {
            return ['success' => false, 'role' => $role, 'message' => 'Linked Student AIUB ID must follow format XX-XXXXX-X.'];
        }
        if (!validate_min_length($linkedName, 3) || !validate_required($address)) {
            return ['success' => false, 'role' => $role, 'message' => 'Linked Student Full Name and Residential Address are required.'];
        }
        if (strlen($password) < 6 || $password !== $confirm) {
            return ['success' => false, 'role' => $role, 'message' => 'Passwords must match and be at least 6 characters long.'];
        }
        if (parentAccountExists($pdo, $mobile, $email)) {
            return ['success' => false, 'role' => $role, 'message' => 'A Parent / Guardian account with this phone or email already exists.'];
        }

        createParentAccount($pdo, [
            'full_name'           => $guardianName,
            'email'               => $email,
            'phone'               => $mobile,
            'relationship'        => validate_allowed($relationship, ['Father', 'Mother', 'Legal Guardian']) ? $relationship : 'Father',
            'linked_student_id'   => $linkedId,
            'linked_student_name' => $linkedName,
            'address'             => $address,
            'password'            => $password,
        ]);

        return [
            'success' => true,
            'role'    => $role,
            'message' => 'Parent / Guardian account registered for ' . $guardianName . ' and linked to Student ID ' . $linkedId . '.',
        ];
    }

    // Admin role registration
    $adminName    = clean_input($input['adminName'] ?? '');
    $staffId      = strtoupper(clean_input($input['staffId'] ?? ''));
    $staffEmail   = strtolower(clean_input($input['staffEmail'] ?? ''));
    $staffPhone   = clean_input($input['staffPhone'] ?? '');
    $designation  = clean_input($input['designation'] ?? 'Chief Transport Administrator');
    $hub          = clean_input($input['operationsHub'] ?? 'Kuril Permanent Campus');
    $pin          = clean_input($input['securityPin'] ?? '');
    $authCode     = strtoupper(clean_input($input['authCode'] ?? ''));
    $password     = (string)($input['password'] ?? '');
    $confirm      = (string)($input['confirmPassword'] ?? '');
    $expectedCode = strtoupper(getenv('ADMIN_AUTH_CODE') ?: 'AIUB-TRN-2026');

    if (!validate_min_length($adminName, 3) || !validate_required($staffId)) {
        return ['success' => false, 'role' => $role, 'message' => 'Administrator Full Name and Employee / Staff ID are required.'];
    }
    if (!validate_admin_email($staffEmail)) {
        return ['success' => false, 'role' => $role, 'message' => 'Official AIUB Staff Email must end with @aiub.edu.'];
    }
    if (!validate_bd_phone($staffPhone)) {
        return ['success' => false, 'role' => $role, 'message' => 'Enter a valid Official Bangladesh mobile number.'];
    }
    if (!validate_pin($pin)) {
        return ['success' => false, 'role' => $role, 'message' => 'Transport Control PIN must be exactly 4 numeric digits.'];
    }
    if ($authCode !== $expectedCode) {
        return ['success' => false, 'role' => $role, 'message' => 'Invalid Department Authorization Code (Hint: AIUB-TRN-2026).'];
    }
    if (strlen($password) < 8 || $password !== $confirm) {
        return ['success' => false, 'role' => $role, 'message' => 'Administrator password must be at least 8 characters and match.'];
    }
    if (adminAccountExists($pdo, $staffId, $staffEmail)) {
        return ['success' => false, 'role' => $role, 'message' => 'An Administrator account with that Staff ID or email already exists.'];
    }

    createAdminAccount($pdo, [
        'full_name'      => $adminName,
        'staff_id'       => $staffId,
        'email'          => $staffEmail,
        'phone'          => $staffPhone,
        'designation'    => $designation,
        'operations_hub' => $hub,
        'pin'            => $pin,
        'password'       => $password,
    ]);

    return [
        'success' => true,
        'role'    => $role,
        'message' => 'Administrator account registered for ' . $adminName . ' (' . $staffId . ').',
    ];
}
