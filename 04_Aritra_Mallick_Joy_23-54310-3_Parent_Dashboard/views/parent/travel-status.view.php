<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Travel Status Monitoring Card — AIUB BMS Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="travel-status.css" />
    <script defer src="travel-status-ajax.js"></script>
  </head>
  <body>
    <div class="card-preview-wrapper">
      <section class="travel-status-card" aria-labelledby="travel-heading">
        <div class="feature-card-header">
          <h2 id="travel-heading" class="feature-card-title">Travel Status Monitoring</h2>
          <span class="feature-meta text-green" id="ts-pass-meta"><?= $passActive ? 'Pass Verified' : e($pass['status'] ?? 'Pending') ?></span>
        </div>

        <div class="feature-card-body">
          <div class="highlight-box">
            <div class="highlight-row">
              <span class="highlight-kicker">Today's Shift</span>
              <span class="highlight-kicker mono"><?= e(date('d M Y')) ?></span>
            </div>
            <strong class="highlight-main text-amber" id="ts-status-text"><?= e($student['travel_status'] ?: 'In Transit to AIUB Campus') ?></strong>
            <span class="highlight-sub mono">Bus <?= e($bus['bus_number']) ?> &middot; Seat <?= e($seatShort) ?></span>
          </div>

          <dl class="compact-list">
            <div class="compact-row">
              <dt>Digital Pass ID</dt>
              <dd class="mono" id="ts-pass-code"><?= e($pass['pass_code'] ?? 'Not Issued') ?></dd>
            </div>
            <?php foreach (array_slice($bookings, 0, 2) as $bk): ?>
              <div class="compact-row">
                <dt><?= e($bk['booking_date']) ?> (<?= e($bk['bus_number']) ?>)</dt>
                <dd class="text-green"><?= e($bk['status']) ?> (<?= e($bk['seat_number']) ?>)</dd>
              </div>
            <?php endforeach; ?>
            <div class="compact-row">
              <dt>Helper Contact</dt>
              <dd class="mono"><?= e($driver['helper_phone'] ?? '+880 1819-554210') ?></dd>
            </div>
          </dl>

          <div style="text-align:right;font-size:0.8rem;">
            <a href="index.php" style="color:#003366;font-weight:700;text-decoration:none;">← Back to Dashboard</a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
