<?php
/**
 * Model: Parent TravelStatusModel (MVC — Model Layer for parent/travel-status.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentTravelStatusCard(PDO $pdo, array $sessionUser): array
{
    $data = loadParentPortalData($pdo, $sessionUser);
    return [
        'student'  => $data['student'],
        'bus'      => $data['bus'],
        'driver'   => $data['driver'],
        'pass'     => $data['pass'],
        'bookings' => $data['bookings'],
    ];
}
