<?php
/**
 * Controller: Parent LayoutController (MVC — Controller Layer for parent/layout.html)
 */

require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/db.php';
require_once __DIR__ . '/../../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/auth.php';
require_once __DIR__ . '/../../models/parent/LayoutModel.php';

$user    = require_role('parent');
$data    = getParentLayoutData(db(), $user);
$parent  = $data['parent'];
$student = $data['student'];

require __DIR__ . '/../../views/parent/layout.view.php';
