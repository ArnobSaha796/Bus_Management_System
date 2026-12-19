<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Drivers - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="drivers.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="drivers-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">MANAGE DRIVERS</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-driver-search" class="bms-ajax-search" placeholder="Quick filter drivers (AJAX)..." aria-label="Search Drivers" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add New Driver</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Manage Drivers Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Full Name</th>
                <th>Phone Number</th>
                <th>License Number</th>
                <th>Assigned Bus</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="drivers-tbody">
              <?php foreach ($drivers as $drv): ?>
                <tr>
                  <td class="fw-bold"><?= e($drv['full_name']) ?></td>
                  <td><?= e($drv['phone']) ?></td>
                  <td><?= e($drv['license_number']) ?></td>
                  <td><span class="bus-link"><?= e($drv['assigned_bus']) ?></span></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Driver" onclick='openEditDriver(<?= json_encode($drv, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Driver" onclick='openViewDriver(<?= json_encode($drv, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Driver" onclick='openDeleteDriver(<?= (int)$drv["id"] ?>, <?= json_encode($drv["full_name"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-user-tie"></i> Register New Driver</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="drivers.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-group">
                <label for="add-driver-name">Driver Full Name</label>
                <input type="text" id="add-driver-name" name="full_name" placeholder="e.g., Md. Jahangir Alam" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-driver-phone">Phone Number</label>
                  <input type="tel" id="add-driver-phone" name="phone" placeholder="e.g., +880 1711-000000" required />
                </div>
                <div class="form-group">
                  <label for="add-driver-license">BRTA License Number</label>
                  <input type="text" id="add-driver-license" name="license_number" placeholder="e.g., DL-DHK-2022-11904" required />
                </div>
              </div>
              <div class="form-group">
                <label for="add-driver-bus">Assign to Bus</label>
                <select id="add-driver-bus" name="assigned_bus">
                  <?php foreach ($busList as $bn): ?>
                    <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Driver</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Driver Profile</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="drivers.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-drv-id" />
              <div class="form-group">
                <label for="edit-driver-name">Driver Full Name</label>
                <input type="text" id="edit-driver-name" name="full_name" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-driver-phone">Phone Number</label>
                  <input type="tel" id="edit-driver-phone" name="phone" required />
                </div>
                <div class="form-group">
                  <label for="edit-driver-license">BRTA License Number</label>
                  <input type="text" id="edit-driver-license" name="license_number" required />
                </div>
              </div>
              <div class="form-group">
                <label for="edit-driver-bus">Assigned Bus</label>
                <select id="edit-driver-bus" name="assigned_bus">
                  <?php foreach ($busList as $bn): ?>
                    <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Driver</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Driver Profile Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Full Name</span><span class="detail-value" id="view-drv-name"></span></div>
              <div class="detail-item"><span class="detail-label">Phone Number</span><span class="detail-value" id="view-drv-phone"></span></div>
              <div class="detail-item"><span class="detail-label">License Number</span><span class="detail-value" id="view-drv-lic"></span></div>
              <div class="detail-item"><span class="detail-label">Assigned Bus</span><span class="detail-value" id="view-drv-bus"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Remove Driver</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="drivers.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-drv-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to remove driver <strong id="del-drv-name"></strong> from the system?</p>
                <p class="text-danger-note">The assigned bus will require a new driver assignment.</p>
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
