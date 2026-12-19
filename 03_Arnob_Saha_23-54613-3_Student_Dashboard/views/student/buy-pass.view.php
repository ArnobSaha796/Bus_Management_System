<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Choose Your Bus Pass - AIUB BMS</title>
  <link rel="stylesheet" href="buy-pass.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="buy-pass-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="pricing-wrapper">
        <h2 class="pricing-title">Choose Your Bus Pass</h2>
        <p class="pricing-subtitle">Select a plan for bus <?= e($student['assigned_bus'] ?: 'Mirpur-01') ?></p>

        <?php if ($flash): ?>
          <div id="buy-pass-flash" class="bms-flash bms-flash-<?= e($flash['type']) ?>" style="text-align:left;"><?= e($flash['message']) ?></div>
        <?php else: ?>
          <div id="buy-pass-flash" class="bms-flash" style="display:none;text-align:left;"></div>
        <?php endif; ?>

        <section class="pricing-grid">
          <article class="plan-card border-cyan">
            <div class="plan-header bg-cyan">Daily Pass</div>
            <form method="post" action="buy-pass.php" class="plan-body buy-pass-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="plan" value="daily" />
              <div class="plan-price">৳<strong>50</strong><span>/day</span></div>
              <p class="plan-validity">Valid for one day</p>
              <label class="date-label" for="date-daily">Start Date:</label>
              <input id="date-daily" name="start_date" type="date" class="date-input" value="<?= e($today) ?>" required />
              <label class="date-label" for="method-daily">Payment Method:</label>
              <select id="method-daily" name="payment_method" class="date-input">
                <option value="bKash">bKash</option>
                <option value="Nagad">Nagad</option>
                <option value="SSLCommerz">SSLCommerz</option>
              </select>
              <label class="date-label" for="trx-daily">Transaction ID:</label>
              <input id="trx-daily" name="trx_id" type="text" class="date-input" placeholder="e.g., BKX849201" required />
              <button type="submit" class="btn-buy bg-cyan">Buy Now</button>
            </form>
          </article>

          <article class="plan-card border-green">
            <div class="plan-header bg-green">Monthly Pass</div>
            <form method="post" action="buy-pass.php" class="plan-body buy-pass-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="plan" value="monthly" />
              <div class="plan-price">৳<strong>1200</strong><span>/mo</span></div>
              <p class="plan-validity">Valid for One Month</p>
              <label class="date-label" for="date-monthly">Start Date:</label>
              <input id="date-monthly" name="start_date" type="date" class="date-input" value="<?= e($today) ?>" required />
              <label class="date-label" for="method-monthly">Payment Method:</label>
              <select id="method-monthly" name="payment_method" class="date-input">
                <option value="bKash">bKash</option>
                <option value="Nagad">Nagad</option>
                <option value="SSLCommerz">SSLCommerz</option>
              </select>
              <label class="date-label" for="trx-monthly">Transaction ID:</label>
              <input id="trx-monthly" name="trx_id" type="text" class="date-input" placeholder="e.g., NGD740118" required />
              <button type="submit" class="btn-buy bg-green">Buy Now</button>
            </form>
          </article>

          <article class="plan-card border-blue">
            <div class="plan-header bg-blue">Semester Pass</div>
            <form method="post" action="buy-pass.php" class="plan-body buy-pass-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="plan" value="semester" />
              <div class="plan-price">৳<strong>4000</strong><span>/sem</span></div>
              <p class="plan-validity">Valid for This Semester</p>
              <label class="date-label" for="date-semester">Start Date:</label>
              <input id="date-semester" name="start_date" type="date" class="date-input" value="<?= e($today) ?>" required />
              <label class="date-label" for="method-semester">Payment Method:</label>
              <select id="method-semester" name="payment_method" class="date-input">
                <option value="bKash">bKash</option>
                <option value="Nagad">Nagad</option>
                <option value="SSLCommerz">SSLCommerz</option>
              </select>
              <label class="date-label" for="trx-semester">Transaction ID:</label>
              <input id="trx-semester" name="trx_id" type="text" class="date-input" placeholder="e.g., SSL920384" required />
              <button type="submit" class="btn-buy bg-blue">Buy Now</button>
            </form>
          </article>
        </section>
      </div>
    </main>
  </div>
</body>
</html>
