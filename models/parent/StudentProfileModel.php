<?php
/**
 * Model: Parent StudentProfileModel (MVC — Model Layer for parent/student-profile.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentStudentProfileCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'parent'  => $data['parent'],
        'student' => $data['student'],
        'pass'    => $data['pass'],
    ];
}
