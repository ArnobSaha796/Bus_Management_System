<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Booking History - AIUB BMS</title>
  <link rel="stylesheet" href="bookings.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="bookings-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="bookings-wrapper">
        <h2 class="bookings-title">My Booking History</h2>

        <?php if ($flash): ?>
          <div id="bookings-flash" class="bms-flash bms-flash-<?= e($flash['type']) ?>" style="text-align:left;"><?= e($flash['message']) ?></div>
        <?php else: ?>
          <div id="bookings-flash" class="bms-flash" style="display:none;text-align:left;"></div>
        <?php endif; ?>

        <div class="table-container">
          <table class="booking-table">
            <thead>
              <tr>
                <th>Booking Date</th>
                <th>Route Info</th>
                <th>Bus &amp; Time</th>
                <th>Seat Number</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="bookings-tbody">
              <?php if (empty($bookings)): ?>
                <tr>
                  <td colspan="6" class="empty-message">You have not booked any seats yet!</td>
                </tr>
              <?php endif; ?>
              <?php foreach ($bookings as $b): ?>
                <?php $cancelled = $b['status'] === 'Cancelled'; ?>
                <tr data-booking-row="<?= (int)$b['id'] ?>">
                  <td><strong><?= e($b['booking_date']) ?></strong></td>
                  <td><?= e($b['route_name']) ?></td>
                  <td><strong><?= e($b['bus_number']) ?></strong> · <?= e(substr($b['departure_time'], 0, 5)) ?></td>
                  <td>Seat <?= e($b['seat_number']) ?></td>
                  <td>
                    <span class="bms-badge <?= $cancelled ? 'bms-badge-danger' : 'bms-badge-success' ?>">
                      <?= e($b['status']) ?>
                    </span>
                  </td>
                  <td>
                    <?php if ($cancelled): ?>
                      <span style="color:#94a3b8;font-size:12px;">Cancelled</span>
                    <?php else: ?>
                      <form method="post" action="bookings.php" class="cancel-booking-form" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                        <input type="hidden" name="action" value="cancel" />
                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>" />
                        <button type="submit" style="background:#fff;color:#dc3545;border:1px solid #dc3545;padding:5px 10px;border-radius:5px;font-size:12px;font-weight:600;cursor:pointer;">Cancel</button>
                      </form>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="booking-actions">
          <a href="schedules.php" class="btn-primary-outline">Book Another Seat</a>
          <a href="index.php" class="btn-secondary-solid">Back to Dashboard</a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
