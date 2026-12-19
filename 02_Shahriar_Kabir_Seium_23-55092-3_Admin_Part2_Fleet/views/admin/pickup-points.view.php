<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Pickup Points - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="pickup-points.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="pickup-points-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">MANAGE PICKUP POINTS</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-point-search" class="bms-ajax-search" placeholder="Quick filter stops (AJAX)..." aria-label="Search Pickup Points" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add New Point</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Manage Pickup Points Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Point Name</th>
                <th>Description</th>
                <th>Route</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="points-tbody">
              <?php foreach ($points as $pt): ?>
                <tr>
                  <td class="fw-bold"><?= e($pt['name']) ?></td>
                  <td><?= e($pt['description']) ?></td>
                  <td><?= e($pt['route_name']) ?></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Point" onclick='openEditPoint(<?= json_encode($pt, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Point" onclick='openViewPoint(<?= json_encode($pt, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Point" onclick='openDeletePoint(<?= (int)$pt["id"] ?>, <?= json_encode($pt["name"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-location-dot"></i> Add New Pickup Point</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pickup-points.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-group">
                <label for="add-point-name">Pickup Point Name</label>
                <input type="text" id="add-point-name" name="name" placeholder="e.g., Kuril Bishwa Road Footbridge" required />
              </div>
              <div class="form-group">
                <label for="add-point-desc">Description / Landmark</label>
                <input type="text" id="add-point-desc" name="description" placeholder="e.g., Beside Jamuna Future Park North Gate" required />
              </div>
              <div class="form-group">
                <label for="add-point-route">Assign to Route</label>
                <select id="add-point-route" name="route_name">
                  <?php foreach ($routeList as $rn): ?>
                    <option value="<?= e($rn) ?>"><?= e($rn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Point</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Pickup Point</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pickup-points.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-pt-id" />
              <div class="form-group">
                <label for="edit-point-name">Pickup Point Name</label>
                <input type="text" id="edit-point-name" name="name" required />
              </div>
              <div class="form-group">
                <label for="edit-point-desc">Description / Landmark</label>
                <input type="text" id="edit-point-desc" name="description" required />
              </div>
              <div class="form-group">
                <label for="edit-point-route">Assigned Route</label>
                <select id="edit-point-route" name="route_name">
                  <?php foreach ($routeList as $rn): ?>
                    <option value="<?= e($rn) ?>"><?= e($rn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Point</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Pickup Point Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Point Name</span><span class="detail-value" id="view-pt-name"></span></div>
              <div class="detail-item"><span class="detail-label">Landmark Description</span><span class="detail-value" id="view-pt-desc"></span></div>
              <div class="detail-item"><span class="detail-label">Assigned Route</span><span class="detail-value" id="view-pt-route"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Pickup Point</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="pickup-points.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-pt-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to delete pickup point <strong id="del-pt-name"></strong>?</p>
                <p class="text-danger-note">Students assigned to this stop will need to select a new pickup point.</p>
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
