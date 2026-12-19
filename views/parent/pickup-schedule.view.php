<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pickup Point &amp; Schedule Card — AIUB BMS Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="pickup-schedule.css" />
    <script defer src="pickup-schedule-ajax.js"></script>
  </head>
  <body>
    <div class="card-preview-wrapper">
      <section class="pickup-schedule-card" aria-labelledby="pickup-heading">
        <div class="feature-card-header">
          <h2 id="pickup-heading" class="feature-card-title">Pickup Point &amp; Schedule</h2>
          <span class="feature-meta mono">Route <?= e($routeCode) ?></span>
        </div>

        <div class="feature-card-body">
          <div class="highlight-box">
            <span class="highlight-kicker">Designated Boarding Point</span>
            <strong class="highlight-main" id="ps-boarding-point"><?= e($student['pickup_point'] ?: 'Mirpur 12 Metro Station') ?></strong>
            <span class="highlight-sub mono">Morning: <?= e($depFormatted) ?> &middot; Return: <?= e($schedule['return_time']) ?></span>
          </div>

          <table class="mini-table">
            <thead>
              <tr>
                <th>Day</th>
                <th>Pickup</th>
                <th>Return</th>
                <th class="text-right">Seat</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Sun – Tue</td>
                <td class="mono"><?= e($depFormatted) ?></td>
                <td class="mono"><?= e($schedule['return_time']) ?></td>
                <td class="mono text-right"><?= e($seatShort) ?></td>
              </tr>
              <tr class="active-table-row">
                <td><strong>Wed (Today)</strong></td>
                <td class="mono"><?= e($depFormatted) ?></td>
                <td class="mono"><?= e($schedule['return_time']) ?></td>
                <td class="mono text-right"><?= e($seatShort) ?></td>
              </tr>
              <tr>
                <td>Thursday</td>
                <td class="mono"><?= e($depFormatted) ?></td>
                <td class="mono">03:30 PM</td>
                <td class="mono text-right"><?= e($seatShort) ?></td>
              </tr>
            </tbody>
          </table>

          <div style="text-align:right;font-size:0.8rem;">
            <a href="index.php" style="color:#003366;font-weight:700;text-decoration:none;">← Back to Dashboard</a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
