<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Feedback &amp; SOS Alerts - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="feedback-sos.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="feedback-sos-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">FEEDBACK, COMPLAINTS &amp; SOS ALERTS</h2>
            <div class="heading-underline"></div>
          </div>
          <div class="header-controls">
            <div class="filter-tabs" role="tablist">
              <a href="feedback-sos.php?filter=all" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>" style="text-decoration:none;">All Issues (<?= count($allIssues) ?>)</a>
              <a href="feedback-sos.php?filter=sos" class="filter-tab <?= $filter === 'sos' ? 'active' : '' ?>" style="text-decoration:none;">SOS Alerts (<?= $sosCount ?>)</a>
              <a href="feedback-sos.php?filter=complaint" class="filter-tab <?= $filter === 'complaint' ? 'active' : '' ?>" style="text-decoration:none;">Complaints (<?= $compCount ?>)</a>
              <a href="feedback-sos.php?filter=resolved" class="filter-tab <?= $filter === 'resolved' ? 'active' : '' ?>" style="text-decoration:none;">Resolved (<?= $resCount ?>)</a>
            </div>
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Log Issue</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Feedback, Complaints and SOS Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Submitted By</th>
                <th>Category</th>
                <th>Bus &amp; Route</th>
                <th>Issue / Feedback Details</th>
                <th>Status</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="issues-tbody">
              <?php foreach ($issues as $fb): ?>
                <?php
                  $catBadge = $fb['category'] === 'SOS Emergency' ? 'badge-sos' : ($fb['category'] === 'Complaint' ? 'badge-complaint' : 'badge-feedback');
                  $stBadge = $fb['status'] === 'Urgent' ? 'status-open' : ($fb['status'] === 'Resolved' ? 'status-resolved' : 'status-pending');
                ?>
                <tr>
                  <td>
                    <div class="cell-stack">
                      <span class="primary-text"><?= e($fb['submitted_by_name']) ?></span>
                      <span class="sub-text"><?= e($fb['submitted_by_email']) ?></span>
                    </div>
                  </td>
                  <td><span class="badge-category <?= $catBadge ?>"><?= e($fb['category']) ?></span></td>
                  <td>
                    <div class="cell-stack">
                      <span class="bus-link"><?= e($fb['bus_number']) ?></span>
                      <span class="sub-text"><?= e($fb['location']) ?></span>
                    </div>
                  </td>
                  <td><?= e($fb['description']) ?></td>
                  <td><span class="<?= $stBadge ?>"><?= e($fb['status']) ?></span></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <?php if ($fb['status'] !== 'Resolved'): ?>
                        <form action="feedback-sos.php" method="post" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                          <input type="hidden" name="action" value="resolve" />
                          <input type="hidden" name="id" value="<?= (int)$fb['id'] ?>" />
                          <button type="submit" class="btn-resolve">Resolve</button>
                        </form>
                      <?php endif; ?>
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Issue" onclick='openEditIssue(<?= json_encode($fb, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Issue" onclick='openViewIssue(<?= json_encode($fb, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Issue" onclick='openDeleteIssue(<?= (int)$fb["id"] ?>, <?= json_encode($fb["submitted_by_name"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-comment-medical"></i> Log New Issue / SOS Alert</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="feedback-sos.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-row">
                <div class="form-group">
                  <label for="add-issue-user">Submitted By (Name or Email)</label>
                  <input type="text" id="add-issue-user" name="submitted_by" placeholder="23-54334-3@student.aiub.edu" required />
                </div>
                <div class="form-group">
                  <label for="add-issue-cat">Category</label>
                  <select id="add-issue-cat" name="category">
                    <option value="SOS Emergency">SOS Emergency</option>
                    <option value="Complaint" selected>Complaint</option>
                    <option value="Feedback">Feedback</option>
                  </select>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-issue-bus">Bus Number</label>
                  <select id="add-issue-bus" name="bus_number">
                    <?php foreach ($busList as $bn): ?>
                      <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="add-issue-loc">Location / Stop</label>
                  <input type="text" id="add-issue-loc" name="location" placeholder="e.g., Near Kuril Flyover" required />
                </div>
              </div>
              <div class="form-group">
                <label for="add-issue-desc">Issue / Feedback Details</label>
                <textarea id="add-issue-desc" name="description" rows="3" required></textarea>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Issue</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Resolve / Update Issue</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="feedback-sos.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-fb-id" />
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-issue-cat">Category</label>
                  <select id="edit-issue-cat" name="category">
                    <option value="SOS Emergency">SOS Emergency</option>
                    <option value="Complaint">Complaint</option>
                    <option value="Feedback">Feedback</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="edit-issue-status">Resolution Status</label>
                  <select id="edit-issue-status" name="status">
                    <option value="Urgent">Urgent</option>
                    <option value="In Review">In Review</option>
                    <option value="Resolved">Resolved</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label for="edit-issue-note">Admin Resolution Note</label>
                <textarea id="edit-issue-note" name="resolution_note" rows="3"></textarea>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update &amp; Resolve</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Issue / SOS Alert Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Submitted By</span><span class="detail-value" id="view-fb-user"></span></div>
              <div class="detail-item"><span class="detail-label">Category</span><span class="detail-value" id="view-fb-cat"></span></div>
              <div class="detail-item"><span class="detail-label">Bus &amp; Location</span><span class="detail-value" id="view-fb-loc"></span></div>
              <div class="detail-item"><span class="detail-label">Description</span><span class="detail-value" id="view-fb-desc"></span></div>
              <div class="detail-item"><span class="detail-label">Status</span><span class="detail-value" id="view-fb-status"></span></div>
              <div class="detail-item"><span class="detail-label">Resolution Note</span><span class="detail-value" id="view-fb-note"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Issue Record</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="feedback-sos.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-fb-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to delete this record submitted by <strong id="del-fb-name"></strong>?</p>
                <p class="text-danger-note">This record will be permanently removed from the admin log.</p>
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
