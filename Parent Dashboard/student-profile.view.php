<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Profile Card — AIUB BMS Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="student-profile.css" />
    <script defer src="student-profile-ajax.js"></script>
  </head>
  <body>
    <div class="card-preview-wrapper">
      <section class="student-profile-card" aria-labelledby="student-profile-heading">
        <div class="card-top-bar"></div>

        <div class="student-card-body">
          <div class="cap-icon-box" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.8">
              <path d="M22 10L12 5 2 10l10 5 10-5z" />
              <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" />
              <path d="M22 10v6" />
            </svg>
          </div>

          <h2 id="student-profile-heading" class="student-heading">Student Profile</h2>
          <p class="student-name" id="card-stu-name"><?= e($student['full_name']) ?></p>
          <p class="student-id-text">
            ID: <span class="mono" id="card-stu-id"><?= e($student['student_id']) ?></span> &middot; <?= e($student['department'] ?: 'CSE (FST)') ?>
          </p>

          <div class="pass-status-line">
            <span class="pass-label">Bus Pass Status:</span>
            <span class="pass-status-active" id="card-pass-status"><?= $pass ? e($pass['status']) . ($passActive ? ' ✓' : '') : 'Not Issued' ?></span>
          </div>

          <hr class="card-divider" />

          <dl class="student-meta-list">
            <div class="meta-row">
              <dt>Travel Status:</dt>
              <dd class="text-amber" id="card-travel-status"><?= e($student['travel_status'] ?: 'Onboard · In Transit') ?></dd>
            </div>
            <div class="meta-row">
              <dt>Reserved Seat:</dt>
              <dd class="mono"><?= e($student['seat_label'] ?: 'B-04 (Window)') ?></dd>
            </div>
            <div class="meta-row">
              <dt>Pickup Point:</dt>
              <dd id="card-pickup"><?= e($student['pickup_point'] ?: 'Kuril') ?></dd>
            </div>
            <div class="meta-row">
              <dt>Emergency Contact:</dt>
              <dd><strong><?= e($parent['phone']) ?></strong></dd>
            </div>
          </dl>

          <div class="student-card-footer">
            <span>Pass Valid Until: <strong class="mono"><?= e($pass['valid_until'] ?? 'N/A') ?></strong></span>
            <a href="index.php" style="color:#003366;font-weight:700;text-decoration:none;">← Dashboard</a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
