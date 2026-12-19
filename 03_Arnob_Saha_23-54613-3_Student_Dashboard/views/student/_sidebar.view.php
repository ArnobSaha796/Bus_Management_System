<?php
// Shared Student Sidebar View Partial ($student and $user expected from Controller)
$displayEmail = $student['email'] ?? $user['email'] ?? '';
$displayId    = $student['student_id'] ?? $user['student_id'] ?? '';
?>
<aside class="sidebar">
  <div>
    <div class="sidebar-brand">
      <div class="brand-logo"><i class="fa-solid fa-bus"></i></div>
      <div class="brand-text">
        <h1>AIUB BMS</h1>
        <span>STUDENT PANEL</span>
      </div>
    </div>

    <nav class="sidebar-nav" aria-label="Student Dashboard Navigation">
      <a href="index.php" class="nav-item active">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
      </a>
    </nav>
  </div>

  <div class="sidebar-footer">
    <div class="user-profile">
      <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
      <div class="user-info">
        <p class="user-email"><?= e($displayEmail) ?></p>
        <span class="user-role">Student<?= $displayId ? ' · ' . e($displayId) : '' ?></span>
      </div>
    </div>
    <a href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/logout.php" class="btn-logout" style="text-decoration:none;">
      <i class="fa-solid fa-right-from-bracket"></i>
      <span>Log Out</span>
    </a>
  </div>
</aside>
