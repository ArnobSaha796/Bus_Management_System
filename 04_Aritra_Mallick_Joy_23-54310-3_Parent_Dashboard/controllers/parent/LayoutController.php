<?php
/**
 * Controller: Parent LayoutController (MVC — Controller Layer for parent/layout.html)
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/parent/LayoutModel.php';

$user    = require_role('parent');
$data    = getParentLayoutData(db(), $user);
$parent  = $data['parent'];
$student = $data['student'];

require __DIR__ . '/../../views/parent/layout.view.php';
