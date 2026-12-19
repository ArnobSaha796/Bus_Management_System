<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pending Pass Requests - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="pending-passes.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="pending-passes-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">PENDING PASS REQUESTS</h2>
            <div class="heading-underline"></div>
          </div>

          <div class="header-controls">
            <div class="filter-tabs" role="tablist">
              <a href="pending-passes.php?filter=all" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>" style="text-decoration:none;">All Requests (<?= count($allPasses) ?>)</a>
              <a href="pending-passes.php?filter=pending" class="filter-tab <?= $filter === 'pending' ? 'active' : '' ?>" style="text-decoration:none;">Pending (<?= $pendingCount ?>)</a>
              <a href="pending-passes.php?filter=approved" class="filter-tab <?= $filter === 'approved' ? 'active' : '' ?>" style="text-decoration:none;">Approved (<?= $approvedCount ?>)</a>
            </div>
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add Pass Request</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Pending Pass Requests Table">
          <table class="pass-table">
            <thead>
              <tr>
                <th>Student Email</th>
                <th>Pass Type</th>
                <th>Price</th>
                <th>Status</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="passes-tbody">
              <?php foreach ($passes as $p): ?>
                <tr>
                  <td>
                    <div class="student-cell">
                      <span class="student-email"><?= e($p['student_email']) ?></span>
                      <span class="student-meta"><?= e($p['student_name']) ?> · <?= e($p['bus_number']) ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="pass-type-cell">
                      <span class="pass-name"><?= e($p['pass_type']) ?></span>
                      <span class="pass-validity"><?= e($p['valid_until']) ?> · <?= e($p['trx_id']) ?></span>
                    </div>
                  </td>
                  <td class="price-cell"><?= e($p['price']) ?></td>
                  <td>
                    <div class="status-cell">
                      <span class="status-badge <?= $p['status'] === 'Approved' ? 'status-approved' : 'status-pending' ?>"><?= e($p['status']) ?></span>
                      <?php if ($p['payment_verified']): ?>
                        <span class="payment-verified"><i class="fa-solid fa-circle-check"></i> Payment Verified</span>
                      <?php else: ?>
                        <span class="payment-unverified"><i class="fa-solid fa-clock"></i> Unverified Payment</span>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td class="text-right">
                    <div class="action-buttons">
                      <?php if (!$p['payment_verified']): ?>
                        <form action="pending-passes.php" method="post" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                          <input type="hidden" name="action" value="verify" />
                          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
                          <button type="submit" class="btn-action btn-verify"><i class="fa-solid fa-shield-halved"></i> Verify</button>
                        </form>
                      <?php elseif ($p['status'] === 'Pending'): ?>
                        <form action="pending-passes.php" method="post" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                          <input type="hidden" name="action" value="approve" />
                          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
                          <button type="submit" class="btn-action btn-approve"><i class="fa-solid fa-check"></i> Approve</button>
                        </form>
                      <?php endif; ?>
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Request" onclick='openEditPass(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Request" onclick='openViewPass(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Request" onclick='openDeletePass(<?= (int)$p["id"] ?>, <?= json_encode($p["student_email"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-plus-circle"></i> Add New Pass Request</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pending-passes.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-group">
                <label for="add-email">Student University Email</label>
                <input type="email" id="add-email" name="student_email" placeholder="23-54334-3@student.aiub.edu" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-pass-type">Pass Type</label>
                  <select id="add-pass-type" name="pass_type">
                    <option value="Monthly Pass (Two-Way)">Monthly Pass (Two-Way) - 2,200 BDT</option>
                    <option value="Monthly Pass (Morning Only)">Monthly Pass (Morning Only) - 1,400 BDT</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="add-bus">Assigned Bus</label>
                  <select id="add-bus" name="bus_number">
                    <?php foreach ($busList as $bn): ?>
                      <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-trx">Payment Transaction ID</label>
                  <input type="text" id="add-trx" name="trx_id" placeholder="e.g., bKash BKX9948210" required />
                </div>
                <div class="form-group">
                  <label for="add-status">Initial Status</label>
                  <select id="add-status" name="status">
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Create Pass Request</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit / Verify Pass Request</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pending-passes.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-pass-id" />
              <div class="form-group">
                <label for="edit-email">Student Email</label>
                <input type="email" id="edit-email" name="student_email" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-pass-type">Pass Type</label>
                  <select id="edit-pass-type" name="pass_type">
                    <option value="Monthly Pass (Two-Way)">Monthly Pass (Two-Way)</option>
                    <option value="Monthly Pass (Morning Only)">Monthly Pass (Morning Only)</option>
                    <option value="Daily Pass">Daily Pass</option>
                    <option value="Monthly Pass">Monthly Pass</option>
                    <option value="Semester Pass">Semester Pass</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="edit-price">Price (BDT)</label>
                  <input type="text" id="edit-price" name="price" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-payment">Payment Verification</label>
                  <select id="edit-payment" name="payment_verified">
                    <option value="1">Payment Verified</option>
                    <option value="0">Unverified Payment</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="edit-approval">Pass Approval Status</label>
                  <select id="edit-approval" name="status">
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Declined">Declined</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Changes</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Pass Request Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Student Name</span><span class="detail-value" id="view-pass-name"></span></div>
              <div class="detail-item"><span class="detail-label">Student Email</span><span class="detail-value" id="view-pass-email"></span></div>
              <div class="detail-item"><span class="detail-label">Assigned Bus</span><span class="detail-value" id="view-pass-bus"></span></div>
              <div class="detail-item"><span class="detail-label">Pass Type &amp; Validity</span><span class="detail-value" id="view-pass-type"></span></div>
              <div class="detail-item"><span class="detail-label">Payment Info</span><span class="detail-value" id="view-pass-trx"></span></div>
              <div class="detail-item"><span class="detail-label">Status</span><span class="detail-value" id="view-pass-status"></span></div>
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
              <h3><i class="fa-solid fa-triangle-exclamation"></i> Decline / Delete Pass Request</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pending-passes.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-pass-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to remove the bus pass request for <strong id="del-pass-email"></strong>?</p>
                <p class="text-danger-note">This action cannot be undone.</p>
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
