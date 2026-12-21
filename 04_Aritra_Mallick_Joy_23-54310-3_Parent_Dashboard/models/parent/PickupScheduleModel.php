<?php
/**
 * Model: Parent PickupScheduleModel (MVC — Model Layer for parent/pickup-schedule.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentPickupScheduleCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'student'  => $data['student'],
        'schedule' => $data['schedule'],
        'route'    => $data['route'],
    ];
}
