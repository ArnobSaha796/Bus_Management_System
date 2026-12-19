<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Live Bus Tracking - AIUB BMS</title>
  <link rel="stylesheet" href="live-tracking.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="live-tracking-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="tracking-wrapper">
        <div class="bms-toolbar">
          <h2 class="tracking-title" style="margin-bottom:0;">LIVE BUS TRACKING</h2>
          <form method="get" action="live-tracking.php" id="tracking-bus-form" style="display:flex;gap:8px;align-items:center;">
            <label for="bus-select" style="font-size:13px;font-weight:700;color:#334155;">Select Bus:</label>
            <select id="bus-select" name="bus" style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13.5px;">
              <?php foreach ($buses as $b): ?>
                <option value="<?= e($b) ?>" <?= $b === $selectedBus ? 'selected' : '' ?>><?= e($b) ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>

        <section class="tracking-card">
          <div class="tracking-header">
            <div class="bus-summary">
              <h3 id="track-bus-heading"><?= e($selectedBus) ?> (<?= e($schedule['route_name'] ?? 'AIUB Campus Route') ?>)</h3>
              <p id="track-driver-meta">
                Driver: <?= e($driver['full_name'] ?? 'Assigned Duty Driver') ?>
                &bull; Contact: <?= e($driver['phone'] ?? '+880 1711-000000') ?>
                &bull; Pickup: <?= e($student['pickup_point'] ?: 'Kuril') ?>
              </p>
            </div>
            <div class="eta-box">
              <span>Estimated Arrival</span>
              <strong id="track-eta-val">18 mins</strong>
            </div>
          </div>

          <div class="route-progress" id="track-stops-grid" style="grid-template-columns: repeat(<?= count($routeStops) ?>, 1fr);">
            <?php foreach ($routeStops as $idx => $stop): ?>
              <?php
                $cls = '';
                $label = 'Upcoming';
                if ($idx < $activeIndex) {
                    $cls = 'completed';
                    $label = 'Departed';
                } elseif ($idx === $activeIndex) {
                    $cls = 'active';
                    $label = 'Current Location';
                } elseif ($idx === count($routeStops) - 1) {
                    $label = 'Destination';
                }
              ?>
              <div class="stop-card <?= $cls ?>">
                <span class="stop-status"><?= $label ?></span>
                <strong><?= sprintf('%02d. %s', $idx + 1, e($stop)) ?></strong>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <div class="back-actions">
          <a href="index.php" class="btn-secondary">Back to Dashboard</a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
