<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bus Schedules - AIUB BMS</title>
  <link rel="stylesheet" href="schedules.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="schedules-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="schedules-container">
        <div class="bms-toolbar">
          <h2 class="schedules-heading" style="margin-bottom:0;">BUS SCHEDULES</h2>
          <form method="get" action="schedules.php" id="schedule-search-form" style="display:flex;gap:8px;">
            <input type="text" id="schedule-search-input" name="q" value="<?= e($search) ?>" placeholder="Search bus or route..." style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13.5px;" />
            <button type="submit" style="padding:8px 14px;background:#003366;color:#fff;border:none;border-radius:6px;font-size:13.5px;font-weight:600;cursor:pointer;">Search</button>
          </form>
        </div>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <div class="schedule-table-card">
          <table class="schedule-table">
            <thead>
              <tr>
                <th>Route Info</th>
                <th>Bus Info</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="student-schedules-tbody">
              <?php if (empty($schedules)): ?>
                <tr><td colspan="3" style="text-align:center;color:#64748b;padding:28px;">No matching bus schedules found.</td></tr>
              <?php endif; ?>
              <?php foreach ($schedules as $s): ?>
                <tr>
                  <td>
                    <div class="route-path"><?= e($s['route_name']) ?></div>
                    <div class="route-time"><i class="fa-regular fa-clock"></i> <?= e($s['days_of_week']) ?> at <?= e(substr($s['departure_time'], 0, 5)) ?> (Return: <?= e($s['return_time']) ?>)</div>
                  </td>
                  <td><span class="bus-code"><?= e($s['bus_number']) ?></span></td>
                  <td class="text-right">
                    <button
                      type="button"
                      class="btn-book"
                      style="cursor:pointer;"
                      onclick='openBookModal(<?= (int)$s["id"] ?>, <?= json_encode($s["bus_number"]) ?>, <?= json_encode($s["route_name"]) ?>, <?= json_encode(substr($s["departure_time"], 0, 5)) ?>)'
                    >
                      <i class="fa-solid fa-check"></i> Book Trip
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div id="book-trip-modal" class="bms-modal-overlay" role="dialog" aria-labelledby="book-modal-title">
        <div class="bms-modal-box">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
            <h3 id="book-modal-title" style="font-size:18px;font-weight:700;color:#003366;">Book Trip Seat</h3>
            <button type="button" onclick="closeBookModal()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#64748b;">&times;</button>
          </div>
          <p id="book-modal-desc" style="font-size:13px;color:#475569;margin-bottom:16px;"></p>

          <form action="schedules.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
            <input type="hidden" name="schedule_id" id="book-schedule-id" />
            <div style="margin-bottom:14px;">
              <label for="book-date" style="display:block;font-size:12.5px;font-weight:700;color:#334155;margin-bottom:6px;">Travel Date</label>
              <input id="book-date" name="booking_date" type="date" value="<?= e(date('Y-m-d')) ?>" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13.5px;" />
            </div>
            <div style="margin-bottom:18px;">
              <label for="book-seat" style="display:block;font-size:12.5px;font-weight:700;color:#334155;margin-bottom:6px;">Preferred Seat</label>
              <input id="book-seat" name="seat_number" type="text" value="B-05" placeholder="e.g., B-05" required style="width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13.5px;" />
            </div>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
              <button type="button" onclick="closeBookModal()" style="padding:9px 16px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;border-radius:6px;font-weight:600;cursor:pointer;">Cancel</button>
              <button type="submit" style="padding:9px 16px;border:none;background:#198754;color:#fff;border-radius:6px;font-weight:600;cursor:pointer;">Confirm Booking</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
