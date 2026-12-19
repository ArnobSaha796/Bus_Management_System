<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registered Buses - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="buses.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="buses-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">REGISTERED BUSES</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-bus-search" class="bms-ajax-search" placeholder="Quick filter buses (AJAX)..." aria-label="Search Buses" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add New Bus</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Registered Buses Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Bus Number</th>
                <th>Bus Plate Number</th>
                <th class="text-center">Seat Capacity</th>
                <th class="text-center">Status</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="buses-tbody">
              <?php foreach ($buses as $bus): ?>
                <?php
                  $badge = $bus['status'] === 'Maintenance' ? 'badge-status-maintenance' : ($bus['status'] === 'Inactive' ? 'badge-status-inactive' : 'badge-status-active');
                ?>
                <tr>
                  <td class="fw-bold"><?= e($bus['bus_number']) ?></td>
                  <td><?= e($bus['plate_number']) ?></td>
                  <td class="text-center"><span class="badge-capacity"><?= (int)$bus['seat_capacity'] ?> Seats</span></td>
                  <td class="text-center"><span class="<?= $badge ?>"><?= e($bus['status']) ?></span></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Bus" onclick='openEditBus(<?= json_encode($bus, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Bus" onclick='openViewBus(<?= json_encode($bus, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Bus" onclick='openDeleteBus(<?= (int)$bus["id"] ?>, <?= json_encode($bus["bus_number"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-bus"></i> Add New Bus</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="buses.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-row">
                <div class="form-group">
                  <label for="add-bus-no">Bus Number</label>
                  <input type="text" id="add-bus-no" name="bus_number" placeholder="e.g., Uttara-01" required />
                </div>
                <div class="form-group">
                  <label for="add-plate">Bus Plate Number</label>
                  <input type="text" id="add-plate" name="plate_number" placeholder="e.g., DHAKA METRO-BA 14-2201" />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-seats">Seat Capacity</label>
                  <input type="number" id="add-seats" name="seat_capacity" value="40" min="10" max="60" required />
                </div>
                <div class="form-group">
                  <label for="add-status">Operational Status</label>
                  <select id="add-status" name="status">
                    <option value="Active">Active</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Bus</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Registered Bus</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="buses.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-bus-id" />
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-bus-no">Bus Number</label>
                  <input type="text" id="edit-bus-no" name="bus_number" required />
                </div>
                <div class="form-group">
                  <label for="edit-plate">Bus Plate Number</label>
                  <input type="text" id="edit-plate" name="plate_number" />
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-seats">Seat Capacity</label>
                  <input type="number" id="edit-seats" name="seat_capacity" min="10" max="60" required />
                </div>
                <div class="form-group">
                  <label for="edit-status">Status</label>
                  <select id="edit-status" name="status">
                    <option value="Active">Active</option>
                    <option value="Maintenance">Maintenance</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Bus</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Bus Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Bus Number</span><span class="detail-value" id="view-bus-no"></span></div>
              <div class="detail-item"><span class="detail-label">Plate Number</span><span class="detail-value" id="view-bus-plate"></span></div>
              <div class="detail-item"><span class="detail-label">Capacity</span><span class="detail-value" id="view-bus-seats"></span></div>
              <div class="detail-item"><span class="detail-label">Status</span><span class="detail-value" id="view-bus-status"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Registered Bus</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="buses.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-bus-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to remove bus <strong id="del-bus-name"></strong> from the system?</p>
                <p class="text-danger-note">All associated schedules and seat assignments for this bus will be unlinked.</p>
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
