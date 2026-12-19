<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Bus Management System - Admin Panel (Part 2: Fleet &amp; Scheduling)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="dashboard.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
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

        <section class="dashboard-grid" aria-label="Administrator Part 2 Fleet Modules">
          <article class="dashboard-card" id="manage-buses">
            <div class="card-icon-circle"><i class="fa-solid fa-bus"></i></div>
            <h3 class="card-title">Manage Buses</h3>
            <div class="card-stat-line" data-stat="buses"><?= $activeBuses ?> Active · <?= $totalBuses ?> Registered</div>
            <p class="card-description">Add, update or remove buses and schedules from the system.</p>
            <a href="buses.php" class="btn-card-action">Manage Buses</a>
          </article>

          <article class="dashboard-card" id="manage-drivers">
            <div class="card-icon-circle card-icon-driver"><i class="fa-solid fa-user-tie"></i></div>
            <h3 class="card-title">Manage Drivers</h3>
            <div class="card-stat-line" data-stat="drivers"><?= $totalDrivers ?> Assigned Drivers</div>
            <p class="card-description">Register new drivers and assign them to specific buses.</p>
            <a href="drivers.php" class="btn-card-action">Manage Drivers</a>
          </article>

          <article class="dashboard-card" id="manage-routes">
            <div class="card-icon-circle"><i class="fa-solid fa-route"></i></div>
            <h3 class="card-title">Manage Routes</h3>
            <div class="card-stat-line" data-stat="routes"><?= $totalRoutes ?> Active Routes</div>
            <p class="card-description">Create or modify routes and their start/end points.</p>
            <a href="routes.php" class="btn-card-action">Manage Routes</a>
          </article>

          <article class="dashboard-card" id="pickup-points">
            <div class="card-icon-circle"><i class="fa-solid fa-location-dot"></i></div>
            <h3 class="card-title">Pickup Points</h3>
            <div class="card-stat-line" data-stat="pickupPoints"><?= $totalPickups ?> Designated Stops</div>
            <p class="card-description">Add multiple pickup and drop-off points for each route.</p>
            <a href="pickup-points.php" class="btn-card-action">Manage Points</a>
          </article>

          <article class="dashboard-card" id="manage-schedules">
            <div class="card-icon-circle"><i class="fa-regular fa-clock"></i></div>
            <h3 class="card-title">Manage Schedules</h3>
            <div class="card-stat-line" data-stat="schedules"><?= $totalScheds ?> Scheduled Trips</div>
            <p class="card-description">Set specific departure times and assign buses to routes.</p>
            <a href="schedules.php" class="btn-card-action">Manage Schedules</a>
          </article>
        </section>
      </main>
    </div>
  </body>
</html>
