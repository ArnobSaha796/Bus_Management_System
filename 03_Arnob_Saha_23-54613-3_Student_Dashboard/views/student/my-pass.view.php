<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>My Bus Pass / Receipt - AIUB BMS</title>
  <link rel="stylesheet" href="my-pass.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="my-pass-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="receipt-container">
        <h2 class="page-title">My Bus Pass / Receipt</h2>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($pass): ?>
          <article class="pass-card" id="pass-receipt-card">
            <div class="pass-card-header" id="pass-header-bar" style="background-color: <?= $headerBg ?>;">
              <span class="check-badge"><i id="pass-header-icon" class="fa-solid fa-<?= $pass['status'] === 'Approved' ? 'check' : 'clock' ?>"></i></span>
              <span id="pass-header-label"><?= e($headerLabel) ?></span>
            </div>

            <div class="pass-card-body">
              <div class="ticket-icon"><i class="fa-solid fa-ticket"></i></div>
              <h3 class="pass-type" id="pass-type-text"><?= e($pass['pass_type']) ?></h3>

              <div class="pass-details">
                <div class="detail-row">
                  <span class="detail-label">Pass Code:</span>
                  <span class="detail-value" id="pass-code-text"><?= e($pass['pass_code']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Student Email:</span>
                  <span class="detail-value" id="pass-email-text"><?= e($pass['student_email']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Assigned Bus:</span>
                  <span class="detail-value" id="pass-bus-text"><?= e($pass['bus_number']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Amount Paid:</span>
                  <span class="detail-value" id="pass-price-text"><?= e($pass['price']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Payment / TrxID:</span>
                  <span class="detail-value" id="pass-trx-text"><?= e($pass['trx_id']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Valid From:</span>
                  <span class="detail-value" id="pass-from-text"><?= e($pass['valid_from']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="detail-label">Valid Until:</span>
                  <span class="detail-value expiry" id="pass-until-text"><?= e($pass['valid_until']) ?></span>
                </div>
                <div class="detail-row status-row">
                  <span class="detail-label">Current Status:</span>
                  <span class="status-badge" id="pass-status-badge" style="background-color: <?= $headerBg ?>;"><?= e($pass['status']) ?></span>
                </div>
              </div>
            </div>

            <div class="pass-card-footer">
              Show this digital receipt to the bus counter or driver.
            </div>
          </article>
        <?php else: ?>
          <article class="pass-card" style="padding: 36px 28px;">
            <p style="color:#475569;margin-bottom:18px;">You do not have an active or pending bus pass yet.</p>
            <a href="buy-pass.php" style="display:inline-block;padding:10px 20px;background:#0d6efd;color:#fff;border-radius:6px;text-decoration:none;font-weight:600;">Buy a Bus Pass</a>
          </article>
        <?php endif; ?>

        <div style="margin-top:22px;display:flex;justify-content:center;gap:12px;">
          <a href="buy-pass.php" style="padding:9px 18px;border:1px solid #0d6efd;color:#0d6efd;border-radius:6px;text-decoration:none;font-size:13.5px;font-weight:600;">Buy / Renew Pass</a>
          <a href="index.php" style="padding:9px 18px;background:#6c757d;color:#fff;border-radius:6px;text-decoration:none;font-size:13.5px;font-weight:600;">Back to Dashboard</a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
