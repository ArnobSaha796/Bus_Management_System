<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Notifications &amp; Reports - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="notifications-reports.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="notifications-reports-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">NOTIFICATIONS &amp; TRANSPORT REPORTS</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-notif-search" class="bms-ajax-search" placeholder="Quick filter broadcasts (AJAX)..." aria-label="Search Broadcasts" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Send Notification</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="report-summary-grid" aria-label="Transport Summary Metrics">
          <div class="summary-card">
            <span class="summary-label">Active Buses Today</span>
            <strong class="summary-value"><?= sprintf('%02d / %02d', $activeBuses, $totalBuses) ?></strong>
          </div>
          <div class="summary-card">
            <span class="summary-label">Total Seat Reservations</span>
            <strong class="summary-value"><?= (int)$seatsRow['res'] ?> / <?= (int)$seatsRow['cap'] ?></strong>
          </div>
          <div class="summary-card">
            <span class="summary-label">Approved Bus Passes</span>
            <strong class="summary-value"><?= $activePasses ?> Passes</strong>
          </div>
          <div class="summary-card">
            <span class="summary-label">On-Time Arrival Rate</span>
            <strong class="summary-value">96.4%</strong>
          </div>
        </section>

        <section class="table-card" aria-label="Notifications and Travel History Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Notification Title &amp; Message</th>
                <th>Target Audience</th>
                <th>Alert Type</th>
                <th>Sent Time</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="notifs-tbody">
              <?php foreach ($notifications as $n): ?>
                <?php
                  $badgeClass = $n['alert_type'] === 'Arrival Alert' ? 'badge-arrival' : ($n['alert_type'] === 'Departure Alert' ? 'badge-departure' : 'badge-announcement');
                ?>
                <tr>
                  <td>
                    <div class="cell-stack">
                      <span class="primary-text"><?= e($n['title']) ?></span>
                      <span class="sub-text"><?= e($n['message']) ?></span>
                    </div>
                  </td>
                  <td><?= e($n['audience']) ?></td>
                  <td><span class="badge-type <?= $badgeClass ?>"><?= e($n['alert_type']) ?></span></td>
                  <td><?= e($n['sent_time']) ?></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Notification" onclick='openEditNotif(<?= json_encode($n, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Notification" onclick='openViewNotif(<?= json_encode($n, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Notification" onclick='openDeleteNotif(<?= (int)$n["id"] ?>, <?= json_encode($n["title"]) ?>)'><i class="fa-solid fa-trash"></i></button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </section>

        <!-- ADD MODAL -->
        <div id="modal-add" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-solid fa-paper-plane"></i> Send New Notification</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="notifications-reports.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-group">
                <label for="add-notif-title">Notification Title</label>
                <input type="text" id="add-notif-title" name="title" placeholder="e.g., Dhanmondi-01 Bus Arrived at AIUB" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-notif-target">Target Audience</label>
                  <select id="add-notif-target" name="audience">
                    <option>All Registered Students &amp; Parents</option>
                    <option>Students &amp; Linked Parents (Mirpur-01)</option>
                    <option>Students &amp; Linked Parents (Gazipur-01)</option>
                    <option>Students &amp; Linked Parents (Jatrabari-01)</option>
                    <option>Students &amp; Linked Parents (Dhanmondi-01)</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="add-notif-type">Alert Type</label>
                  <select id="add-notif-type" name="alert_type">
                    <option>Departure Alert</option>
                    <option>Arrival Alert</option>
                    <option>Announcement</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="add-notif-msg">Notification Message</label>
                <textarea id="add-notif-msg" name="message" rows="3" placeholder="Enter arrival/departure update..." required></textarea>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Broadcast Alert</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Notification</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="notifications-reports.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-notif-id" />
              <div class="form-group">
                <label for="edit-notif-title">Notification Title</label>
                <input type="text" id="edit-notif-title" name="title" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-notif-target">Target Audience</label>
                  <select id="edit-notif-target" name="audience">
                    <option>All Registered Students &amp; Parents</option>
                    <option>Students &amp; Linked Parents (Mirpur-01)</option>
                    <option>Students &amp; Linked Parents (Gazipur-01)</option>
                    <option>Students &amp; Linked Parents (Jatrabari-01)</option>
                    <option>Students &amp; Linked Parents (Dhanmondi-01)</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="edit-notif-type">Alert Type</label>
                  <select id="edit-notif-type" name="alert_type">
                    <option>Departure Alert</option>
                    <option>Arrival Alert</option>
                    <option>Announcement</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="edit-notif-msg">Message Content</label>
                <textarea id="edit-notif-msg" name="message" rows="3" required></textarea>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Alert</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Notification &amp; Report Log</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Title</span><span class="detail-value" id="view-notif-title"></span></div>
              <div class="detail-item"><span class="detail-label">Target Audience</span><span class="detail-value" id="view-notif-aud"></span></div>
              <div class="detail-item"><span class="detail-label">Alert Category</span><span class="detail-value" id="view-notif-type"></span></div>
              <div class="detail-item"><span class="detail-label">Delivery Status</span><span class="detail-value" id="view-notif-del"></span></div>
              <div class="detail-item"><span class="detail-label">Message</span><span class="detail-value" id="view-notif-msg"></span></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn-modal-cancel" onclick="closeModals()">Close</button>
            </div>
          </div>
        </div>

        <!-- DELETE MODAL -->
        <div id="modal-delete" class="modal-overlay" role="dialog">
          <div class="modal-box modal-box-sm">
            <div class="modal-header modal-header-danger">
              <h3><i class="fa-solid fa-trash"></i> Delete Notification Log</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="notifications-reports.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-notif-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to delete <strong id="del-notif-title"></strong>?</p>
                <p class="text-danger-note">This entry will be permanently removed from transport history.</p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-danger">Confirm Delete</button>
              </div>
            </form>
          </div>
        </div>
      </main>
    </div>
  </body>
</html>
