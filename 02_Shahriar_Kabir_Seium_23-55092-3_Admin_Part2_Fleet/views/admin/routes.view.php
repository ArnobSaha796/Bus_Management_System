<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Routes - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="routes.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="routes-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">MANAGE ROUTES &amp; PICKUP POINTS</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-route-search" class="bms-ajax-search" placeholder="Quick filter routes (AJAX)..." aria-label="Search Routes" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add New Route</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Manage Routes Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Route Name</th>
                <th>Start Point</th>
                <th>End Point</th>
                <th>Pickup Points</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="routes-tbody">
              <?php foreach ($routes as $rt): ?>
                <?php $stopCount = $rt['stops'] !== '' ? count(array_filter(array_map('trim', explode(',', $rt['stops'])))) : 0; ?>
                <tr>
                  <td class="fw-bold"><?= e($rt['name']) ?></td>
                  <td><?= e($rt['start_point']) ?></td>
                  <td><?= e($rt['end_point']) ?></td>
                  <td><?= $stopCount ?> Stops</td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Route" onclick='openEditRoute(<?= json_encode($rt, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Route" onclick='openViewRoute(<?= json_encode($rt, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Route" onclick='openDeleteRoute(<?= (int)$rt["id"] ?>, <?= json_encode($rt["name"]) ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-solid fa-route"></i> Add New Route</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="routes.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-group">
                <label for="add-route-name">Route Path Name</label>
                <input type="text" id="add-route-name" name="name" placeholder="e.g., Uttara House Building → Airport → Kuril → AIUB" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="add-start">Start Point</label>
                  <input type="text" id="add-start" name="start_point" placeholder="e.g., Uttara" required />
                </div>
                <div class="form-group">
                  <label for="add-end">End Point</label>
                  <input type="text" id="add-end" name="end_point" value="AIUB" required />
                </div>
              </div>
              <div class="form-group">
                <label for="add-stops">Pickup Stops (Comma Separated)</label>
                <input type="text" id="add-stops" name="stops" placeholder="e.g., House Building, Jasimuddin, Airport, Kuril" />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Route</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Route</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="routes.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-rt-id" />
              <div class="form-group">
                <label for="edit-route-name">Route Path Name</label>
                <input type="text" id="edit-route-name" name="name" required />
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-start">Start Point</label>
                  <input type="text" id="edit-start" name="start_point" required />
                </div>
                <div class="form-group">
                  <label for="edit-end">End Point</label>
                  <input type="text" id="edit-end" name="end_point" required />
                </div>
              </div>
              <div class="form-group">
                <label for="edit-stops">Pickup Stops</label>
                <input type="text" id="edit-stops" name="stops" />
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Route</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Route &amp; Pickup Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Route Name</span><span class="detail-value" id="view-rt-name"></span></div>
              <div class="detail-item"><span class="detail-label">Start Point</span><span class="detail-value" id="view-rt-start"></span></div>
              <div class="detail-item"><span class="detail-label">End Point</span><span class="detail-value" id="view-rt-end"></span></div>
              <div class="detail-item"><span class="detail-label">Pickup Stops</span><span class="detail-value" id="view-rt-stops"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Route</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="routes.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-rt-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to delete route <strong id="del-rt-name"></strong>?</p>
                <p class="text-danger-note">Linked pickup points and schedules on this route will be affected.</p>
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
