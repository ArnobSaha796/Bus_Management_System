<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AIUB Bus Management System - Student Panel</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="index-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content" id="dashboard">
      <header class="page-header">
        <h2>DASHBOARD</h2>
        <div class="header-underline"></div>
      </header>

      <section class="dashboard-grid" aria-label="Core Student Transport Actions">
        <article class="feature-card" id="my-pass">
          <div class="icon-circle"><i class="fa-solid fa-id-card"></i></div>
          <h3>My Pass</h3>
          <span class="card-stat-line <?= ($latestPass['status'] ?? '') === 'Pending' ? 'is-warning' : '' ?>" id="stat-my-pass">
            <?= $latestPass ? e($latestPass['pass_type'] . ' · ' . $latestPass['status']) : 'No Pass Active' ?>
          </span>
          <p>View your digital bus pass, validity dates, and payment status.</p>
          <a href="my-pass.php" class="btn-outline">View Pass</a>
        </article>

        <article class="feature-card" id="schedules">
          <div class="icon-circle"><i class="fa-solid fa-calendar-days"></i></div>
          <h3>Bus Schedules</h3>
          <span class="card-stat-line" id="stat-schedules"><?= $scheduleCount ?> Active Schedules</span>
          <p>Check available bus timetables, routes, and book your daily trip.</p>
          <a href="schedules.php" class="btn-outline">View Schedules</a>
        </article>

        <article class="feature-card" id="buy-pass">
          <div class="icon-circle"><i class="fa-solid fa-ticket"></i></div>
          <h3>Buy Pass</h3>
          <span class="card-stat-line">Daily / Monthly / Semester</span>
          <p>Purchase daily, monthly, or semester bus passes for your commute.</p>
          <a href="buy-pass.php" class="btn-outline">Buy Pass Now</a>
        </article>

        <article class="feature-card" id="bookings">
          <div class="icon-circle"><i class="fa-solid fa-book-bookmark"></i></div>
          <h3>My Bookings</h3>
          <span class="card-stat-line" id="stat-bookings"><?= $activeBookings ?> Confirmed Trip<?= $activeBookings === 1 ? '' : 's' ?></span>
          <p>Manage your booked trips, check status, or cancel reservations.</p>
          <a href="bookings.php" class="btn-outline">View Bookings</a>
        </article>
      </section>

      <section class="dashboard-grid" aria-label="Additional Student Modules">
        <article class="feature-card" id="live-tracking">
          <div class="icon-circle"><i class="fa-solid fa-location-dot"></i></div>
          <h3>Live Bus Tracking</h3>
          <span class="card-stat-line" id="stat-bus">Bus: <?= e($student['assigned_bus'] ?: 'Unassigned') ?></span>
          <p>Track current bus location, estimated arrival time, and assigned route.</p>
          <a href="live-tracking.php" class="btn-outline">Track Bus Live</a>
        </article>

        <article class="feature-card" id="notifications">
          <div class="icon-circle"><i class="fa-solid fa-bell"></i></div>
          <h3>Notifications &amp; History</h3>
          <span class="card-stat-line <?= $unreadAlerts > 0 ? 'is-warning' : '' ?>" id="stat-notifications"><?= $unreadAlerts ?> Unread Alert<?= $unreadAlerts === 1 ? '' : 's' ?></span>
          <p>Receive bus arrival and departure updates and keep a travel history.</p>
          <a href="notifications.php" class="btn-outline">View Notifications</a>
        </article>

        <article class="feature-card" id="feedback-sos">
          <div class="icon-circle"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <h3>Feedback &amp; SOS Alert</h3>
          <span class="card-stat-line is-alert">24/7 Control Room</span>
          <p>Submit transport complaints, share experiences, or trigger an emergency SOS alert.</p>
          <a href="feedback-sos.php" class="btn-outline">Open Feedback &amp; SOS</a>
        </article>

        <article class="feature-card" id="profile">
          <div class="icon-circle"><i class="fa-solid fa-user-check"></i></div>
          <h3>Profile &amp; Pickup Point</h3>
          <span class="card-stat-line" id="stat-pickup"><?= e($student['pickup_point'] ?: 'Set Pickup Point') ?></span>
          <p>Update personal university info, guardian contact, and default pickup stop.</p>
          <a href="profile.php" class="btn-outline">Manage Profile</a>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
