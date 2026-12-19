<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student &amp; Parent Accounts - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="students-parents.css" />
    <link rel="stylesheet" href="../config/common.css" />
    <script defer src="students-parents-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">STUDENT &amp; PARENT ACCOUNTS</h2>
            <div class="heading-underline"></div>
          </div>
          <div class="header-controls">
            <div class="filter-tabs" role="tablist">
              <a href="students-parents.php?filter=all" class="filter-tab <?= $filter === 'all' ? 'active' : '' ?>" style="text-decoration:none;">All Accounts (<?= count($allStudents) ?>)</a>
              <a href="students-parents.php?filter=pending" class="filter-tab <?= $filter === 'pending' ? 'active' : '' ?>" style="text-decoration:none;">Pending (<?= $pendingCount ?>)</a>
              <a href="students-parents.php?filter=approved" class="filter-tab <?= $filter === 'approved' ? 'active' : '' ?>" style="text-decoration:none;">Approved (<?= $approvedCount ?>)</a>
            </div>
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add Account</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Student and Parent Accounts Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Student Name &amp; ID</th>
                <th>Assigned Bus &amp; Pickup</th>
                <th>Linked Parent / Guardian</th>
                <th>Account Status</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="accounts-tbody">
              <?php foreach ($students as $stu): ?>
                <?php
                  $badge = $stu['status'] === 'Approved' ? 'badge-active' : ($stu['status'] === 'Deactivated' ? 'badge-deactivated' : 'badge-pending');
                ?>
                <tr>
                  <td>
                    <div class="cell-stack">
                      <span class="primary-text"><?= e($stu['full_name']) ?></span>
                      <span class="sub-text">ID: <?= e($stu['student_id']) ?> · <?= e($stu['department']) ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="cell-stack">
                      <span class="bus-link"><?= e($stu['assigned_bus'] ?: 'Unassigned') ?></span>
                      <span class="sub-text">Pickup: <?= e($stu['pickup_point'] ?: 'Not Set') ?></span>
                    </div>
                  </td>
                  <td>
                    <div class="cell-stack">
                      <span class="primary-text"><?= e($stu['guardian_name'] ?: 'Unlinked') ?></span>
                      <span class="sub-text"><?= e($stu['guardian_phone'] ?: 'No Contact') ?></span>
                    </div>
                  </td>
                  <td><span class="badge-status <?= $badge ?>"><?= e($stu['status']) ?></span></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <?php if ($stu['status'] === 'Pending Approval'): ?>
                        <form action="students-parents.php" method="post" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
                          <input type="hidden" name="action" value="approve" />
                          <input type="hidden" name="id" value="<?= (int)$stu['id'] ?>" />
                          <button type="submit" class="btn-action btn-approve">Approve</button>
                        </form>
                      <?php endif; ?>
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Account" onclick='openEditAcc(<?= json_encode($stu, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Account" onclick='openViewAcc(<?= json_encode($stu, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Account" onclick='openDeleteAcc(<?= (int)$stu["id"] ?>, <?= json_encode($stu["full_name"] . " (" . $stu["student_id"] . ")") ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-users-gear"></i> Add Student &amp; Linked Parent</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="students-parents.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-row">
                <div class="form-group">
                  <label for="add-stu-name">Student Full Name</label>
                  <input type="text" id="add-stu-name" name="full_name" placeholder="e.g., Tanvir Ahmed" required />
                </div>
                <div class="form-group">
                  <label for="add-stu-id">University ID</label>
                  <input type="text" id="add-stu-id" name="student_id" placeholder="e.g., 23-54999-3" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-stu-bus">Assigned Bus</label>
                  <select id="add-stu-bus" name="assigned_bus">
                    <?php foreach ($busList as $bn): ?>
                      <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label for="add-stu-pickup">Pickup Point</label>
                  <input type="text" id="add-stu-pickup" name="pickup_point" placeholder="e.g., Mirpur 12 Metro Station" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-parent-name">Parent / Guardian Name</label>
                  <input type="text" id="add-parent-name" name="guardian_name" placeholder="Parent Full Name" required />
                </div>
                <div class="form-group">
                  <label for="add-parent-phone">Parent Phone Number</label>
                  <input type="tel" id="add-parent-phone" name="guardian_phone" placeholder="+880 1711-000000" required />
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Create Account</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Student &amp; Parent Account</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="students-parents.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-acc-id" />
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-stu-name">Student Full Name</label>
                  <input type="text" id="edit-stu-name" name="full_name" required />
                </div>
                <div class="form-group">
                  <label for="edit-stu-id">University ID</label>
                  <input type="text" id="edit-stu-id" name="student_id" required />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-parent-name">Linked Parent Name</label>
                  <input type="text" id="edit-parent-name" name="guardian_name" required />
                </div>
                <div class="form-group">
                  <label for="edit-acc-status">Account Status</label>
                  <select id="edit-acc-status" name="status">
                    <option value="Approved">Approved</option>
                    <option value="Pending Approval">Pending Approval</option>
                    <option value="Deactivated">Deactivated</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Account</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Student &amp; Parent Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Student Name &amp; ID</span><span class="detail-value" id="view-acc-name"></span></div>
              <div class="detail-item"><span class="detail-label">Department</span><span class="detail-value" id="view-acc-dept"></span></div>
              <div class="detail-item"><span class="detail-label">Assigned Bus &amp; Stop</span><span class="detail-value" id="view-acc-bus"></span></div>
              <div class="detail-item"><span class="detail-label">Linked Parent</span><span class="detail-value" id="view-acc-parent"></span></div>
              <div class="detail-item"><span class="detail-label">Status</span><span class="detail-value" id="view-acc-status"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Account</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="students-parents.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-acc-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to remove the account for <strong id="del-acc-name"></strong>?</p>
                <p class="text-danger-note">Both the student and linked parent portal access will be revoked.</p>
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
