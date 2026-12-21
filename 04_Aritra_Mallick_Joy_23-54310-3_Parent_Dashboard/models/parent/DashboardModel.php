<?php
/**
 * Model: Parent DashboardModel (MVC — Model Layer for parent/index.html)
 */
require_once __DIR__ . '/ParentPortalModel.php';

function getParentDashboardData(PDO $pdo, array $sessionUser): array
{
    return loadParentPortalData($pdo, $sessionUser);
}
