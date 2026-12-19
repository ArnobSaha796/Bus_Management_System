<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Feedback &amp; SOS Alert - AIUB BMS</title>
  <link rel="stylesheet" href="feedback-sos.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="feedback-sos-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="support-container">
        <h2 class="support-heading">FEEDBACK, COMPLAINTS &amp; SOS EMERGENCY</h2>

        <?php if ($flash): ?>
          <div id="support-flash" class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php else: ?>
          <div id="support-flash" class="bms-flash" style="display:none;"></div>
        <?php endif; ?>

        <div class="support-grid">
          <form method="post" action="feedback-sos.php" class="sos-card support-ajax-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
            <input type="hidden" name="action" value="sos" />
            <div>
              <div class="sos-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
              <h3>SOS / Emergency Alert</h3>
              <p>In case of an on-route emergency, medical issue, or bus breakdown, trigger an instant SOS to notify AIUB Transport Control and your guardian.</p>

              <div class="form-group">
                <label for="sos-bus">Current Bus</label>
                <select id="sos-bus" name="bus_number">
                  <?php foreach ($buses as $b): ?>
                    <option value="<?= e($b) ?>" <?= $b === ($student['assigned_bus'] ?? '') ? 'selected' : '' ?>><?= e($b) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="sos-location">Current Location / Landmark</label>
                <input id="sos-location" name="location" type="text" value="Near Kuril Flyover" required />
              </div>
            </div>

            <button type="submit" class="btn-sos">
              <i class="fa-solid fa-phone-volume"></i>
              <span>Trigger Emergency SOS</span>
            </button>
          </form>

          <section class="feedback-card">
            <h3>Submit Transport Feedback or Complaint</h3>
            <p>Share your commute experience or report schedule delays and bus issues directly to the Administrator.</p>

            <form method="post" action="feedback-sos.php" class="support-ajax-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="feedback" />
              <div class="form-row">
                <div class="form-group">
                  <label for="report-type">Report Type</label>
                  <select id="report-type" name="report_type">
                    <option value="General Feedback">General Feedback</option>
                    <option value="Service Complaint">Service Complaint</option>
                    <option value="Route Delay">Route Delay</option>
                    <option value="Driver Conduct">Driver Conduct</option>
                  </select>
                </div>

                <div class="form-group">
                  <label for="bus-route">Bus Route</label>
                  <select id="bus-route" name="bus_number">
                    <?php foreach ($buses as $b): ?>
                      <option value="<?= e($b) ?>" <?= $b === ($student['assigned_bus'] ?? '') ? 'selected' : '' ?>><?= e($b) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="form-group">
                <label for="subject">Subject</label>
                <input id="subject" name="subject" type="text" placeholder="Brief summary of the issue or feedback" />
              </div>

              <div class="form-group">
                <label for="description">Detailed Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Describe your experience or transport issue..." required></textarea>
              </div>

              <div class="form-actions">
                <button type="submit" class="btn-submit">Submit Report</button>
                <a href="index.php" class="btn-secondary">Back to Dashboard</a>
              </div>
            </form>
          </section>
        </div>

        <section class="feedback-card" id="recent-reports-section" style="margin-top:24px;<?= empty($myReports) ? 'display:none;' : '' ?>">
          <h3 style="margin-bottom:14px;">Your Recent Submissions</h3>
          <div id="recent-reports-list">
            <?php foreach ($myReports as $r): ?>
              <div style="padding:12px 0;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;gap:12px;align-items:flex-start;">
                <div>
                  <strong style="font-size:13.5px;color:#0f172a;"><?= e($r['category']) ?> · <?= e($r['bus_number']) ?> (<?= e($r['location']) ?>)</strong>
                  <p style="margin:4px 0 0;font-size:13px;color:#475569;"><?= e($r['description']) ?></p>
                </div>
                <span class="bms-badge <?= $r['status'] === 'Resolved' ? 'bms-badge-success' : ($r['status'] === 'Urgent' ? 'bms-badge-danger' : 'bms-badge-warning') ?>">
                  <?= e($r['status']) ?>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
