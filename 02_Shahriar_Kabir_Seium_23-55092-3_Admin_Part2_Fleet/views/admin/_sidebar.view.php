<?php
// Shared Admin Sidebar View Partial ($user and $activeNav expected from Controller)
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo-box"><i class="fa-solid fa-bus"></i></div>
    <div class="brand-text">
      <h1 class="brand-title">AIUB BMS</h1>
      <span class="brand-subtitle">ADMIN PANEL</span>
    </div>
  </div>

  <nav class="sidebar-nav" aria-label="Admin Navigation">
    <a href="index.php" class="nav-item <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>">
      <i class="fa-solid fa-house"></i>
      <span>Home</span>
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="admin-profile">
      <div class="admin-avatar"><i class="fa-solid fa-user"></i></div>
      <div class="admin-info">
        <p class="admin-email"><?= e($user['email']) ?></p>
        <span class="admin-role"><?= e($user['name']) ?></span>
      </div>
    </div>
    <a href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/logout.php?target=admin2" class="btn-logout" style="text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px;">
      <i class="fa-solid fa-right-from-bracket"></i>
      <span>Log Out</span>
    </a>
  </div>
</aside>
