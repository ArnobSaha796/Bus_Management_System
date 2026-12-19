<?php
/**
 * Model: Parent AssignedBusModel (MVC — Model Layer for parent/assigned-bus.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentAssignedBusCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'bus'      => $data['bus'],
        'driver'   => $data['driver'],
        'schedule' => $data['schedule'],
        'route'    => $data['route'],
        'stops'    => $data['stops'],
    ];
}
