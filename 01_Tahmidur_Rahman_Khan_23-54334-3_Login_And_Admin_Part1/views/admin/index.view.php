<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Bus Management System - Admin Panel (Part 1: Operations &amp; Approvals)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="dashboard.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="index-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content" id="dashboard">
        <header class="dashboard-header">
          <h2 class="page-title">DASHBOARD</h2>
          <div class="title-underline"></div>
        </header>

        <section class="dashboard-grid" aria-label="Administrator Part 1 Modules">
          <article class="dashboard-card" id="pass-approvals">
            <div class="card-icon-circle"><i class="fa-solid fa-hourglass-half"></i></div>
            <h3 class="card-title">Pass Approvals</h3>
            <div class="card-stat-line <?= $pendingPasses > 0 ? 'is-warning' : '' ?>" data-stat="passes"><?= $pendingPasses ?> Pending · <?= $totalPasses ?> Total</div>
            <p class="card-description">Review, verify payments, and approve or decline student bus pass requests.</p>
            <a href="pending-passes.php" class="btn-card-action">Manage Requests</a>
          </article>

          <article class="dashboard-card" id="students-parents">
            <div class="card-icon-circle"><i class="fa-solid fa-users-gear"></i></div>
            <h3 class="card-title">Student &amp; Parent Accounts</h3>
            <div class="card-stat-line <?= $pendingAccs > 0 ? 'is-warning' : '' ?>" data-stat="accounts"><?= $pendingAccs ?> Pending · <?= $totalAccs ?> Accounts</div>
            <p class="card-description">View student registrations, approve or deactivate accounts, and manage linked parents.</p>
            <a href="students-parents.php" class="btn-card-action">Manage Accounts</a>
          </article>

          <article class="dashboard-card" id="notifications-reports">
            <div class="card-icon-circle"><i class="fa-solid fa-chart-pie"></i></div>
            <h3 class="card-title">Notifications &amp; Reports</h3>
            <div class="card-stat-line" data-stat="notifications"><?= $totalNotifs ?> Broadcasts Logged</div>
            <p class="card-description">Send arrival/departure updates to students &amp; parents and generate transport reports.</p>
            <a href="notifications-reports.php" class="btn-card-action">Reports &amp; Alerts</a>
          </article>

          <article class="dashboard-card" id="feedback-sos">
            <div class="card-icon-circle"><i class="fa-solid fa-comment-medical"></i></div>
            <h3 class="card-title">Feedback &amp; SOS Alerts</h3>
            <div class="card-stat-line <?= $urgentSos > 0 ? 'is-alert' : ($openIssues > 0 ? 'is-warning' : '') ?>" data-stat="feedback">
              <?= $urgentSos > 0 ? "$urgentSos Urgent SOS · $openIssues Open" : "$openIssues Open · $totalFeedback Total" ?>
            </div>
            <p class="card-description">Review and resolve student feedback, transport complaints, and emergency SOS alerts.</p>
            <a href="feedback-sos.php" class="btn-card-action">Resolve Issues</a>
          </article>
        </section>
      </main>
    </div>
  </body>
</html>
