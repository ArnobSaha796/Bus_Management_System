<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Today's Assigned Bus Card — AIUB BMS Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assigned-bus.css" />
    <script defer src="assigned-bus-ajax.js"></script>
  </head>
  <body>
    <div class="card-preview-wrapper">
      <section class="assigned-bus-card" aria-labelledby="assigned-bus-heading">
        <div class="card-banner-header">
          <h2 id="assigned-bus-heading" class="banner-heading">Today's Assigned Bus</h2>
          <span class="bus-plate mono"><?= e($bus['plate_number']) ?> &middot; Route <?= e($routeCode) ?></span>
        </div>

        <div class="assigned-bus-body">
          <div class="bus-telemetry-grid">
            <div class="telemetry-col">
              <span class="telemetry-label">Bus Name</span>
              <strong class="telemetry-value text-blue" id="ab-bus-name"><?= e($bus['bus_number']) ?></strong>
              <span class="telemetry-sub mono" id="ab-bus-seats"><?= (int)$bus['reserved_seats'] ?>/<?= (int)$bus['seat_capacity'] ?> Seats Occupied</span>
            </div>

            <div class="telemetry-col">
              <span class="telemetry-label">Departure Time</span>
              <strong class="telemetry-value text-red mono"><?= e($depFormatted) ?></strong>
              <span class="telemetry-sub">Return: <span class="mono"><?= e($schedule['return_time']) ?></span></span>
            </div>

            <div class="telemetry-col">
              <span class="telemetry-label">Driver Contact</span>
              <span class="driver-name" id="ab-driver-name"><?= e($driver['full_name']) ?></span>
              <a href="transport-office.php#call-driver" class="btn-call-driver">
                <span>&#9742;</span>
                <span>Call Driver</span>
              </a>
            </div>
          </div>

          <div class="route-tracking-box">
            <div class="route-box-header">
              <span class="route-box-title">Route Tracking:</span>
              <span class="route-box-meta mono" id="ab-status-meta">Status: <?= e($bus['status']) ?> &middot; Progress: 50%</span>
            </div>

            <div class="route-progress-track">
              <div class="route-stop stop-start">Start: <?= e($stops['start']) ?></div>
              <div class="route-line line-completed"></div>
              <div class="route-stop stop-current">Current: <?= e($stops['current']) ?></div>
              <div class="route-line line-upcoming"></div>
              <div class="route-stop stop-end">End: <?= e($stops['end']) ?></div>
            </div>

            <p class="route-note">
              * <?= e($schedule['route_name']) ?> &middot; <a href="index.php" style="color:#003366;font-weight:700;text-decoration:none;">← Back to Dashboard</a>
            </p>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
