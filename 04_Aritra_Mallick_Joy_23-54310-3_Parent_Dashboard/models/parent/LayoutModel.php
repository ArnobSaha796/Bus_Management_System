<?php
/**
 * Model: Parent LayoutModel (MVC — Model Layer for parent/layout.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentLayoutData(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'parent'  => $data['parent'],
        'student' => $data['student'],
    ];
}
