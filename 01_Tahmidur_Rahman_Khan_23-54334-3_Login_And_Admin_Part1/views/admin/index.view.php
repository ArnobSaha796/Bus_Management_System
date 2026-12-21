<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= !empty($hasFleetModule) ? 'AIUB Bus Management System - Admin Panel' : 'AIUB Bus Management System - Admin Panel (Part 1: Operations &amp; Approvals)' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="dashboard.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="index-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content" id="dashboard">
        <header class="dashboard-header">
          <h2 class="page-title">DASHBOARD</h2>
          <div class="title-underline"></div>
        </header>

        <section class="dashboard-grid" aria-label="<?= !empty($hasFleetModule) ? 'Administrator Modules' : 'Administrator Part 1 Modules' ?>">
          <article class="dashboard-card" id="pass-approvals">
            <div class="card-icon-circle"><i class="fa-solid fa-hourglass-half"></i></div>
            <h3 class="card-title">Pass Approvals</h3>
            <div class="card-stat-line <?= $pendingPasses > 0 ? 'is-warning' : '' ?>" data-stat="passes"><?= $pendingPasses ?> Pending · <?= $totalPasses ?> Total</div>
            <p class="card-description">Review, verify payments, and approve or decline student bus pass requests.</p>
            <a href="pending-passes.php" class="btn-card-action">Manage Requests</a>
          </article>

          <?php if (!empty($hasFleetModule)): ?>
          <article class="dashboard-card" id="manage-buses">
            <div class="card-icon-circle"><i class="fa-solid fa-bus"></i></div>
            <h3 class="card-title">Manage Buses</h3>
            <div class="card-stat-line" data-stat="buses"><?= $activeBuses ?> Active · <?= $totalBuses ?> Registered</div>
            <p class="card-description">Add, update or remove buses and schedules from the system.</p>
            <a href="../../02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/buses.php" class="btn-card-action">Manage Buses</a>
          </article>

          <article class="dashboard-card" id="manage-drivers">
            <div class="card-icon-circle card-icon-driver"><i class="fa-solid fa-user-tie"></i></div>
            <h3 class="card-title">Manage Drivers</h3>
            <div class="card-stat-line" data-stat="drivers"><?= $totalDrivers ?> Assigned Drivers</div>
            <p class="card-description">Register new drivers and assign them to specific buses.</p>
            <a href="../../02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/drivers.php" class="btn-card-action">Manage Drivers</a>
          </article>

          <article class="dashboard-card" id="manage-routes">
            <div class="card-icon-circle"><i class="fa-solid fa-route"></i></div>
            <h3 class="card-title">Manage Routes</h3>
            <div class="card-stat-line" data-stat="routes"><?= $totalRoutes ?> Active Routes</div>
            <p class="card-description">Create or modify routes and their start/end points.</p>
            <a href="../../02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/routes.php" class="btn-card-action">Manage Routes</a>
          </article>

          <article class="dashboard-card" id="pickup-points">
            <div class="card-icon-circle"><i class="fa-solid fa-location-dot"></i></div>
            <h3 class="card-title">Pickup Points</h3>
            <div class="card-stat-line" data-stat="pickupPoints"><?= $totalPickups ?> Designated Stops</div>
            <p class="card-description">Add multiple pickup and drop-off points for each route.</p>
            <a href="../../02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/pickup-points.php" class="btn-card-action">Manage Points</a>
          </article>

          <article class="dashboard-card" id="manage-schedules">
            <div class="card-icon-circle"><i class="fa-regular fa-clock"></i></div>
            <h3 class="card-title">Manage Schedules</h3>
            <div class="card-stat-line" data-stat="schedules"><?= $totalScheds ?> Scheduled Trips</div>
            <p class="card-description">Set specific departure times and assign buses to routes.</p>
            <a href="../../02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/schedules.php" class="btn-card-action">Manage Schedules</a>
          </article>
          <?php endif; ?>

          <article class="dashboard-card" id="students-parents">
            <div class="card-icon-circle"><i class="fa-solid fa-users-gear"></i></div>
            <h3 class="card-title">Student &amp; Parent Accounts</h3>
            <div class="card-stat-line <?= $pendingAccs > 0 ? 'is-warning' : '' ?>" data-stat="accounts"><?= $pendingAccs ?> Pending · <?= $totalAccs ?> Accounts</div>
            <p class="card-description">View student registrations, approve or deactivate accounts, and manage linked parents.</p>
            <a href="students-parents.php" class="btn-card-action">Manage Accounts</a>
          </article>

          <article class="dashboard-card" id="notifications-reports">
            <div class="card-icon-circle"><i class="fa-solid fa-chart-pie"></i></div>
            <h3 class="card-title">Notifications &amp; Reports</h3>
            <div class="card-stat-line" data-stat="notifications"><?= $totalNotifs ?> Broadcasts Logged</div>
            <p class="card-description">Send arrival/departure updates to students &amp; parents and generate transport reports.</p>
            <a href="notifications-reports.php" class="btn-card-action">Reports &amp; Alerts</a>
          </article>

          <article class="dashboard-card" id="feedback-sos">
            <div class="card-icon-circle"><i class="fa-solid fa-comment-medical"></i></div>
            <h3 class="card-title">Feedback &amp; SOS Alerts</h3>
            <div class="card-stat-line <?= $urgentSos > 0 ? 'is-alert' : ($openIssues > 0 ? 'is-warning' : '') ?>" data-stat="feedback">
              <?= $urgentSos > 0 ? "$urgentSos Urgent SOS · $openIssues Open" : "$openIssues Open · $totalFeedback Total" ?>
            </div>
            <p class="card-description">Review and resolve student feedback, transport complaints, and emergency SOS alerts.</p>
            <a href="feedback-sos.php" class="btn-card-action">Resolve Issues</a>
          </article>
        </section>
      </main>
    </div>
  </body>
</html>
