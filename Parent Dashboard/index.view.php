<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AIUB Bus Management System — Parent Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="index-ajax.js"></script>
  </head>
  <body>
    <div class="dashboard-layout">
      <aside class="sidebar" aria-label="Parent Portal Sidebar">
        <div class="sidebar-brand">
          <div class="brand-logo" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M8 6v6" /><path d="M15 6v6" /><path d="M2 12h19.6" />
              <path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3" />
              <circle cx="7" cy="18" r="2" /><path d="M9 18h5" /><circle cx="16" cy="18" r="2" />
            </svg>
          </div>
          <div class="brand-info">
            <span class="brand-title">AIUB BMS</span>
            <span class="brand-subtitle">PARENT PANEL</span>
          </div>
        </div>

        <nav class="sidebar-nav" aria-label="Parent Dashboard Navigation">
          <a href="index.php" class="nav-item active">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
              <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
              <polyline points="9 22 9 12 15 12 15 22" />
            </svg>
            <span>Home</span>
          </a>
        </nav>

        <div class="sidebar-footer">
          <div class="user-account">
            <div class="user-avatar" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
              </svg>
            </div>
            <div class="user-details">
              <p class="user-email"><?= e($parent['email']) ?></p>
              <p class="user-role">Parent · <?= e($parent['relationship'] ?: 'Guardian') ?></p>
            </div>
          </div>

          <a href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/logout.php" class="btn-logout" style="text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
            <span>Log Out</span>
          </a>
        </div>
      </aside>

      <div class="main-area" id="home">
        <header class="dashboard-header">
          <div class="header-left">
            <h1 class="dashboard-title">Parent Dashboard</h1>
            <p class="dashboard-subtitle">
              AIUB Campus Transport Monitoring &middot; Linked Student:
              <strong id="par-stu-name"><?= e($student['full_name']) ?></strong> (<span class="mono" id="par-stu-id"><?= e($student['student_id']) ?></span>)
            </p>
          </div>

          <div class="header-right">
            <a href="#call-transport-office" class="btn-helpline">
              <span>&#9742;</span>
              <span>Call Transport Office</span>
            </a>
          </div>
        </header>

        <main class="dashboard-grid-container">
          <div class="grid-row-top">
            <section class="card student-profile-card" aria-labelledby="student-profile-heading">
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
                <p class="student-name"><?= e($student['full_name']) ?></p>
                <p class="student-id-text">
                  ID: <span class="mono"><?= e($student['student_id']) ?></span> &middot; <?= e($student['department'] ?: 'CSE (FST)') ?>
                </p>

                <div class="pass-status-line">
                  <span class="pass-label">Bus Pass Status:</span>
                  <span id="par-pass-status" class="<?= $passActive ? 'pass-status-active' : 'text-amber' ?>">
                    <?= $pass ? e($pass['status']) . ($passActive ? ' ✓' : '') : 'Not Issued' ?>
                  </span>
                </div>

                <hr class="card-divider" />

                <dl class="student-meta-list">
                  <div class="meta-row">
                    <dt>Travel Status:</dt>
                    <dd class="text-amber" id="par-travel-status"><?= e($student['travel_status'] ?: 'Onboard · In Transit') ?></dd>
                  </div>
                  <div class="meta-row">
                    <dt>Reserved Seat:</dt>
                    <dd class="mono"><?= e($student['seat_label'] ?: 'B-04 (Window)') ?></dd>
                  </div>
                  <div class="meta-row">
                    <dt>Pickup Point:</dt>
                    <dd id="par-pickup-point"><?= e($student['pickup_point'] ?: 'Kuril') ?></dd>
                  </div>
                  <div class="meta-row">
                    <dt>Emergency Contact:</dt>
                    <dd><strong><?= e($parent['phone']) ?></strong></dd>
                  </div>
                </dl>

                <div class="student-card-footer">
                  <span>Pass Valid Until: <strong class="mono" id="par-pass-until"><?= e($pass['valid_until'] ?? 'N/A') ?></strong></span>
                  <span class="mono">+880 1711-482910</span>
                </div>
              </div>
            </section>

            <section class="card assigned-bus-card" id="assigned-bus" aria-labelledby="assigned-bus-heading">
              <div class="card-banner-header">
                <h2 id="assigned-bus-heading" class="banner-heading">Today's Assigned Bus</h2>
                <span class="bus-plate mono"><?= e($bus['plate_number']) ?> &middot; Route <?= e($routeCode) ?></span>
              </div>

              <div class="assigned-bus-body">
                <div class="bus-telemetry-grid">
                  <div class="telemetry-col">
                    <span class="telemetry-label">Bus Name</span>
                    <strong class="telemetry-value text-blue" id="par-bus-number"><?= e($bus['bus_number']) ?></strong>
                    <span class="telemetry-sub mono" id="par-bus-seats"><?= (int)$bus['reserved_seats'] ?>/<?= (int)$bus['seat_capacity'] ?> Seats Occupied</span>
                  </div>

                  <div class="telemetry-col">
                    <span class="telemetry-label">Departure Time</span>
                    <strong class="telemetry-value text-red mono"><?= e($depFormatted) ?></strong>
                    <span class="telemetry-sub">Return: <span class="mono"><?= e($schedule['return_time']) ?></span></span>
                  </div>

                  <div class="telemetry-col">
                    <span class="telemetry-label">Driver Contact</span>
                    <span class="driver-name" id="par-driver-name"><?= e($driver['full_name']) ?></span>
                    <a href="#call-driver" class="btn-call-driver">
                      <span>&#9742;</span>
                      <span>Call Driver</span>
                    </a>
                  </div>
                </div>

                <div class="route-tracking-box" id="route-tracking">
                  <div class="route-box-header">
                    <span class="route-box-title">Route Tracking:</span>
                    <span class="route-box-meta mono" id="par-bus-status-meta">Status: <?= e($bus['status']) ?> &middot; Progress: 50%</span>
                  </div>

                  <div class="route-progress-track">
                    <div class="route-stop stop-start">Start: <?= e($stops['start']) ?></div>
                    <div class="route-line line-completed"></div>
                    <div class="route-stop stop-current">Current: <?= e($stops['current']) ?></div>
                    <div class="route-line line-upcoming"></div>
                    <div class="route-stop stop-end">End: <?= e($stops['end']) ?></div>
                  </div>

                  <p class="route-note">
                    * <?= e($schedule['route_name']) ?>
                  </p>
                </div>
              </div>
            </section>
          </div>

          <div class="grid-row-bottom">
            <section class="card feature-card" id="pickup-schedule" aria-labelledby="pickup-heading">
              <div class="feature-card-header">
                <h2 id="pickup-heading" class="feature-card-title">Pickup Point &amp; Schedule</h2>
                <span class="feature-meta mono">Route <?= e($routeCode) ?></span>
              </div>

              <div class="feature-card-body">
                <div class="highlight-box">
                  <span class="highlight-kicker">Designated Boarding Point</span>
                  <strong class="highlight-main"><?= e($student['pickup_point'] ?: 'Mirpur 12 Metro Station') ?></strong>
                  <span class="highlight-sub mono">Morning: <?= e($depFormatted) ?> &middot; Return: <?= e($schedule['return_time']) ?></span>
                </div>

                <table class="mini-table">
                  <thead>
                    <tr>
                      <th>Day</th>
                      <th>Pickup</th>
                      <th>Return</th>
                      <th class="text-right">Seat</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Sun – Tue</td>
                      <td class="mono"><?= e($depFormatted) ?></td>
                      <td class="mono"><?= e($schedule['return_time']) ?></td>
                      <td class="mono text-right"><?= e($seatShort) ?></td>
                    </tr>
                    <tr class="active-table-row">
                      <td><strong>Wed (Today)</strong></td>
                      <td class="mono"><?= e($depFormatted) ?></td>
                      <td class="mono"><?= e($schedule['return_time']) ?></td>
                      <td class="mono text-right"><?= e($seatShort) ?></td>
                    </tr>
                    <tr>
                      <td>Thursday</td>
                      <td class="mono"><?= e($depFormatted) ?></td>
                      <td class="mono">03:30 PM</td>
                      <td class="mono text-right"><?= e($seatShort) ?></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="card feature-card" id="travel-status" aria-labelledby="travel-heading">
              <div class="feature-card-header">
                <h2 id="travel-heading" class="feature-card-title">Travel Status Monitoring</h2>
                <span class="feature-meta text-green"><?= $passActive ? 'Pass Verified' : e($pass['status'] ?? 'Unverified') ?></span>
              </div>

              <div class="feature-card-body">
                <div class="highlight-box">
                  <div class="highlight-row">
                    <span class="highlight-kicker">Current Status</span>
                    <span class="highlight-kicker mono"><?= e(date('d M Y')) ?></span>
                  </div>
                  <strong class="highlight-main text-amber"><?= e($student['travel_status'] ?: 'In Transit to AIUB Campus') ?></strong>
                  <span class="highlight-sub mono">Bus <?= e($bus['bus_number']) ?> &middot; Seat <?= e($seatShort) ?></span>
                </div>

                <dl class="compact-list">
                  <div class="compact-row">
                    <dt>Digital Pass ID</dt>
                    <dd class="mono"><?= e($pass['pass_code'] ?? 'Not Issued') ?></dd>
                  </div>
                  <?php if (!empty($bookings)): ?>
                    <?php foreach (array_slice($bookings, 0, 2) as $bk): ?>
                      <div class="compact-row">
                        <dt><?= e($bk['booking_date']) ?> (<?= e($bk['bus_number']) ?>)</dt>
                        <dd class="<?= $bk['status'] === 'Cancelled' ? 'text-red' : 'text-green' ?>"><?= e($bk['status']) ?> (<?= e($bk['seat_number']) ?>)</dd>
                      </div>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <div class="compact-row">
                      <dt>Helper Contact</dt>
                      <dd class="mono"><?= e($driver['helper_phone'] ?? '+880 1819-554210') ?></dd>
                    </div>
                  <?php endif; ?>
                </dl>
              </div>
            </section>

            <section class="card feature-card" id="notifications" aria-labelledby="notifications-heading">
              <div class="feature-card-header">
                <h2 id="notifications-heading" class="feature-card-title">Arrival &amp; Departure Alerts</h2>
                <span class="feature-meta mono" id="par-unread-count"><?= $unreadCount ?> Unread</span>
              </div>

              <div class="feature-card-body">
                <ul class="alert-list" id="par-alert-list">
                  <?php foreach (array_slice($notifications, 0, 3) as $n): ?>
                    <li class="alert-item <?= (int)$n['is_unread'] === 1 ? 'unread' : '' ?>">
                      <div class="alert-top">
                        <strong class="alert-title"><?= e($n['title']) ?></strong>
                        <span class="alert-time mono"><?= e($n['sent_time']) ?></span>
                      </div>
                      <p class="alert-desc"><?= e($n['message']) ?></p>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </section>
          </div>

          <section class="card transport-office-card" id="transport-office" aria-labelledby="transport-office-heading">
            <div class="transport-card-header">
              <div class="transport-title-group">
                <h2 id="transport-office-heading" class="feature-card-title">Call Transport Office &amp; Emergency Support</h2>
                <p class="transport-subtitle">AIUB Permanent Campus Transport Control Room (Gate-B, Kuratoli, Dhaka)</p>
              </div>
              <span class="transport-status-text text-green">Control Room Open &middot; 07:00 AM – 09:00 PM</span>
            </div>

            <div class="transport-grid">
              <div class="transport-item">
                <span class="transport-label">Transport Helpline Desk</span>
                <strong class="transport-phone mono">+880 2-8414046</strong>
                <span class="transport-note">PABX Ext: <span class="mono">310, 312</span> &middot; Route &amp; Pass Desk</span>
              </div>

              <div class="transport-item">
                <span class="transport-label">24/7 Emergency Dispatch</span>
                <strong class="transport-phone text-red mono">+880 1711-482910</strong>
                <span class="transport-note">Duty Officer: Engr. Kamrul Hasan</span>
              </div>

              <div class="transport-item">
                <span class="transport-label">Assigned Bus Driver (<?= e($bus['bus_number']) ?>)</span>
                <strong class="transport-phone text-blue mono"><?= e($driver['phone']) ?></strong>
                <span class="transport-note"><?= e($driver['full_name']) ?> &middot; Helper: <span class="mono"><?= e($driver['helper_phone'] ?? '01819-554210') ?></span></span>
              </div>

              <div class="transport-item transport-actions">
                <a href="#call-transport-office" class="btn-office-call">
                  <span>&#9742;</span>
                  <span>Connect Transport Office</span>
                </a>
                <a href="#call-driver" class="btn-driver-outline">
                  <span>&#9742;</span>
                  <span>Contact Bus Driver</span>
                </a>
              </div>
            </div>
          </section>
        </main>
      </div>
    </div>

    <div id="call-transport-office" class="contact-modal-overlay" role="dialog" aria-labelledby="modal-office-title">
      <div class="contact-modal-card">
        <div class="contact-modal-header">
          <div>
            <span class="modal-kicker">AIUB Transport Division</span>
            <h3 id="modal-office-title" class="modal-title">Call Transport Office</h3>
          </div>
          <a href="#transport-office" class="modal-close-btn" aria-label="Close Transport Office Card">&times;</a>
        </div>

        <div class="contact-modal-body">
          <div class="call-status-banner">
            <span class="call-pulse-dot"></span>
            <div>
              <strong class="call-status-title">Control Room Line Active</strong>
              <p class="call-status-sub">Kuratoli Permanent Campus &middot; Gate-B Dispatch</p>
            </div>
          </div>

          <dl class="modal-contact-list">
            <div class="modal-contact-row">
              <dt>Primary Hotline</dt>
              <dd class="mono">+880 2-8414046 (Ext. 310)</dd>
            </div>
            <div class="modal-contact-row">
              <dt>Emergency Hotline</dt>
              <dd class="mono text-red">+880 1711-482910</dd>
            </div>
            <div class="modal-contact-row">
              <dt>Transport Coordinator</dt>
              <dd>Engr. Kamrul Hasan</dd>
            </div>
            <div class="modal-contact-row">
              <dt>Official Email</dt>
              <dd class="mono">transport@aiub.edu</dd>
            </div>
          </dl>

          <div class="modal-footer-actions">
            <a href="#transport-office" class="btn-modal-primary">Done</a>
          </div>
        </div>
      </div>
    </div>

    <div id="call-driver" class="contact-modal-overlay" role="dialog" aria-labelledby="modal-driver-title">
      <div class="contact-modal-card">
        <div class="contact-modal-header">
          <div>
            <span class="modal-kicker">Assigned Bus <?= e($bus['bus_number']) ?> &middot; Route <?= e($routeCode) ?></span>
            <h3 id="modal-driver-title" class="modal-title">Driver &amp; Helper Contact</h3>
          </div>
          <a href="#assigned-bus" class="modal-close-btn" aria-label="Close Driver Contact Card">&times;</a>
        </div>

        <div class="contact-modal-body">
          <div class="call-status-banner">
            <span class="call-pulse-dot"></span>
            <div>
              <strong class="call-status-title"><?= e($driver['full_name']) ?></strong>
              <p class="call-status-sub">Currently in transit (<?= e($stops['start']) ?> &rarr; <?= e($stops['end']) ?>)</p>
            </div>
          </div>

          <dl class="modal-contact-list">
            <div class="modal-contact-row">
              <dt>Driver Mobile</dt>
              <dd class="mono"><?= e($driver['phone']) ?></dd>
            </div>
            <div class="modal-contact-row">
              <dt>Bus Helper (Onboard)</dt>
              <dd class="mono"><?= e($driver['helper_phone'] ?? '+880 1819-554210') ?></dd>
            </div>
            <div class="modal-contact-row">
              <dt>Bus Registration</dt>
              <dd class="mono"><?= e($bus['plate_number']) ?></dd>
            </div>
          </dl>

          <div class="modal-footer-actions">
            <a href="#assigned-bus" class="btn-modal-primary">Done</a>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
