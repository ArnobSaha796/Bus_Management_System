<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Arrival &amp; Departure Alerts Card — AIUB BMS Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="notifications.css" />
    <script defer src="notifications-ajax.js"></script>
  </head>
  <body>
    <div class="card-preview-wrapper">
      <section class="notifications-card" aria-labelledby="notifications-heading">
        <div class="feature-card-header">
          <h2 id="notifications-heading" class="feature-card-title">Arrival &amp; Departure Alerts</h2>
          <span class="feature-meta mono" id="pn-unread-count"><?= $unreadCount ?> Unread</span>
        </div>

        <div class="feature-card-body">
          <ul class="alert-list" id="pn-alert-list">
            <?php foreach ($notifications as $n): ?>
              <li class="alert-item <?= (int)$n['is_unread'] === 1 ? 'unread' : '' ?>">
                <div class="alert-top">
                  <strong class="alert-title"><?= e($n['title']) ?></strong>
                  <span class="alert-time mono"><?= e($n['sent_time']) ?></span>
                </div>
                <p class="alert-desc"><?= e($n['message']) ?></p>
              </li>
            <?php endforeach; ?>
          </ul>

          <div style="text-align:right;font-size:0.8rem;">
            <a href="index.php" style="color:#003366;font-weight:700;text-decoration:none;">← Back to Dashboard</a>
          </div>
        </div>
      </section>
    </div>
  </body>
</html>
