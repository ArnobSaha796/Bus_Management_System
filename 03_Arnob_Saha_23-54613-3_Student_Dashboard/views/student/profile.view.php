<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Profile &amp; Pickup Point - AIUB BMS</title>
  <link rel="stylesheet" href="profile.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="profile-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="profile-wrapper">
        <h2 class="profile-heading">STUDENT PROFILE &amp; PICKUP SETTINGS</h2>

        <?php if ($flash): ?>
          <div id="profile-flash" class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php else: ?>
          <div id="profile-flash" class="bms-flash" style="display:none;"></div>
        <?php endif; ?>

        <section class="profile-card">
          <div class="profile-header">
            <div>
              <h3 id="profile-display-title"><?= e($student['full_name']) ?> (<?= e($student['student_id'] ?: 'N/A') ?>)</h3>
              <p><?= e($student['department'] ?: 'Faculty of Science & Technology (CSE)') ?></p>
            </div>
            <span class="approval-status">Admin Status: <?= e($student['status']) ?></span>
          </div>

          <form action="profile.php" method="post" class="profile-form" id="student-profile-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
            <div class="form-grid">
              <div class="form-group">
                <label for="full-name">Full Name</label>
                <input id="full-name" name="full_name" type="text" value="<?= e($student['full_name']) ?>" required />
              </div>

              <div class="form-group">
                <label for="student-id">AIUB Student ID</label>
                <input id="student-id" type="text" value="<?= e($student['student_id'] ?: 'N/A') ?>" readonly class="readonly-input" />
              </div>

              <div class="form-group">
                <label for="student-email">University / Registered Email</label>
                <input id="student-email" name="email" type="email" value="<?= e($student['email']) ?>" required />
              </div>

              <div class="form-group">
                <label for="student-phone">Student Phone Number</label>
                <input id="student-phone" name="phone" type="text" value="<?= e($student['phone']) ?>" required />
              </div>

              <div class="form-group">
                <label for="pickup-point">Preferred Pickup Point</label>
                <select id="pickup-point" name="pickup_point">
                  <?php foreach ($pickupOptions as $pt): ?>
                    <option value="<?= e($pt) ?>" <?= $pt === ($student['pickup_point'] ?? '') ? 'selected' : '' ?>><?= e($pt) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label for="guardian-phone">Linked Parent / Guardian Contact</label>
                <input id="guardian-phone" name="guardian_phone" type="text" value="<?= e($student['guardian_phone'] ?: '') ?>" />
              </div>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn-save">Save Profile Settings</button>
              <a href="index.php" class="btn-secondary">Back to Dashboard</a>
            </div>
          </form>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
