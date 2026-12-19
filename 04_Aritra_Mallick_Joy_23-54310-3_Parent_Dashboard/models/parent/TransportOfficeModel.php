<?php
/**
 * Model: Parent TransportOfficeModel (MVC — Model Layer for parent/transport-office.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentTransportOfficeCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'bus'    => $data['bus'],
        'driver' => $data['driver'],
        'route'  => $data['route'],
        'stops'  => $data['stops'],
    ];
}
