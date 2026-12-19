<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Notifications &amp; History - AIUB BMS</title>
  <link rel="stylesheet" href="notifications.css" />
  <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script defer src="notifications-ajax.js"></script>
</head>
<body>
  <div class="bms-layout">
    <?php include __DIR__ . '/_sidebar.view.php'; ?>

    <main class="main-content">
      <div class="notif-container">
        <div class="bms-toolbar">
          <h2 class="notif-heading" style="margin-bottom:0;">NOTIFICATIONS &amp; TRAVEL HISTORY</h2>
          <div style="display:flex;gap:8px;align-items:center;">
            <a href="notifications.php" style="padding:7px 14px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;<?= $filter !== 'unread' ? 'background:#003366;color:#fff;' : 'background:#e2e8f0;color:#334155;' ?>">All</a>
            <a href="notifications.php?filter=unread" style="padding:7px 14px;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;<?= $filter === 'unread' ? 'background:#003366;color:#fff;' : 'background:#e2e8f0;color:#334155;' ?>">Unread</a>
            <form method="post" action="notifications.php" style="display:inline;">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="mark_all" />
              <button type="submit" style="padding:7px 14px;border-radius:6px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:13px;font-weight:600;cursor:pointer;">Mark All Read</button>
            </form>
          </div>
        </div>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="notif-list" id="student-notif-list">
          <?php if (empty($notifications)): ?>
            <article class="notif-item"><p>No notifications match this filter.</p></article>
          <?php endif; ?>
          <?php foreach ($notifications as $n): ?>
            <article class="notif-item <?= (int)$n['is_unread'] === 1 ? 'unread' : '' ?>" data-notif-id="<?= (int)$n['id'] ?>">
              <div class="notif-meta">
                <span class="notif-type"><?= e($n['alert_type']) ?><?= (int)$n['is_unread'] === 1 ? ' • Unread' : '' ?></span>
                <span class="notif-time"><?= e($n['sent_time']) ?></span>
              </div>
              <h3><?= e($n['title']) ?></h3>
              <p><?= e($n['message']) ?></p>
              <?php if ((int)$n['is_unread'] === 1): ?>
                <form method="post" action="notifications.php" class="mark-read-form" style="margin-top:10px;">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                  <input type="hidden" name="action" value="mark_read" />
                  <input type="hidden" name="id" value="<?= (int)$n['id'] ?>" />
                  <button type="submit" style="padding:5px 12px;border:1px solid #0284c7;background:#fff;color:#0284c7;border-radius:5px;font-size:12px;font-weight:600;cursor:pointer;">Mark as Read</button>
                </form>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </section>

        <div class="back-actions">
          <a href="index.php" class="btn-secondary">Back to Dashboard</a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
