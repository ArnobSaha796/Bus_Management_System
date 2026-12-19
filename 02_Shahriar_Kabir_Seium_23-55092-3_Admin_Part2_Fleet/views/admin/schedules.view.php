<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Schedules - AIUB BMS Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="schedules.css" />
    <link rel="stylesheet" href="../../01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/config/common.css" />
    <script defer src="schedules-ajax.js"></script>
  </head>
  <body>
    <div class="admin-layout">
      <?php include __DIR__ . '/_sidebar.view.php'; ?>

      <main class="main-content">
        <header class="page-header-row">
          <div>
            <h2 class="page-heading">MANAGE SCHEDULES</h2>
            <div class="heading-underline"></div>
          </div>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="search" id="ajax-schedule-search" class="bms-ajax-search" placeholder="Quick filter schedules (AJAX)..." aria-label="Search Schedules" />
            <button type="button" class="btn-primary-add" onclick="openModal('modal-add')">
              <i class="fa-solid fa-plus"></i>
              <span>Add New Schedule</span>
            </button>
          </div>
        </header>

        <?php if ($flash): ?>
          <div class="bms-flash bms-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <section class="table-card" aria-label="Manage Schedules Table">
          <table class="data-table">
            <thead>
              <tr>
                <th>Days of Week</th>
                <th>Departure Time</th>
                <th>Bus</th>
                <th>Route</th>
                <th class="text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="schedules-tbody">
              <?php foreach ($schedules as $sch): ?>
                <tr>
                  <td class="days-cell"><i class="fa-solid fa-calendar-days"></i> <?= e($sch['days_of_week']) ?></td>
                  <td class="time-cell"><?= e($sch['departure_time']) ?></td>
                  <td><span class="bus-link"><?= e($sch['bus_number']) ?></span></td>
                  <td class="route-text"><?= e($sch['route_name']) ?></td>
                  <td class="text-right">
                    <div class="icon-actions">
                      <button type="button" class="btn-icon btn-icon-edit" title="Edit Schedule" onclick='openEditSchedule(<?= json_encode($sch, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                      <button type="button" class="btn-icon btn-icon-view" title="View Schedule" onclick='openViewSchedule(<?= json_encode($sch, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'><i class="fa-regular fa-eye"></i></button>
                      <button type="button" class="btn-icon btn-icon-delete" title="Delete Schedule" onclick='openDeleteSchedule(<?= (int)$sch["id"] ?>, <?= json_encode($sch["departure_time"] . " (" . $sch["bus_number"] . ")") ?>)'><i class="fa-solid fa-trash"></i></button>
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
              <h3><i class="fa-regular fa-clock"></i> Add New Schedule</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="schedules.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="add" />
              <div class="form-row">
                <div class="form-group">
                  <label for="add-sched-days">Days of Week</label>
                  <select id="add-sched-days" name="days_of_week">
                    <option>Sunday - Thursday</option>
                    <option>Sunday - Wednesday</option>
                    <option>Monday - Thursday</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="add-sched-time">Departure Time</label>
                  <input type="text" id="add-sched-time" name="departure_time" value="06:00:00" required />
                </div>
              </div>
              <div class="form-group">
                <label for="add-sched-bus">Assign Bus</label>
                <select id="add-sched-bus" name="bus_number">
                  <?php foreach ($busList as $bn): ?>
                    <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="add-sched-route">Assign Route</label>
                <select id="add-sched-route" name="route_name">
                  <?php foreach ($routeList as $rn): ?>
                    <option value="<?= e($rn) ?>"><?= e($rn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Save Schedule</button>
              </div>
            </form>
          </div>
        </div>

        <!-- EDIT MODAL -->
        <div id="modal-edit" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-pen-to-square"></i> Edit Schedule</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="schedules.php" method="post" class="modal-form">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="edit" />
              <input type="hidden" name="id" id="edit-sch-id" />
              <div class="form-row">
                <div class="form-group">
                  <label for="edit-sched-days">Days of Week</label>
                  <select id="edit-sched-days" name="days_of_week">
                    <option>Sunday - Thursday</option>
                    <option>Sunday - Wednesday</option>
                    <option>Monday - Thursday</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="edit-sched-time">Departure Time</label>
                  <input type="text" id="edit-sched-time" name="departure_time" required />
                </div>
              </div>
              <div class="form-group">
                <label for="edit-sched-bus">Assigned Bus</label>
                <select id="edit-sched-bus" name="bus_number">
                  <?php foreach ($busList as $bn): ?>
                    <option value="<?= e($bn) ?>"><?= e($bn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group">
                <label for="edit-sched-route">Assigned Route</label>
                <select id="edit-sched-route" name="route_name">
                  <?php foreach ($routeList as $rn): ?>
                    <option value="<?= e($rn) ?>"><?= e($rn) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeModals()">Cancel</button>
                <button type="submit" class="btn-modal-submit">Update Schedule</button>
              </div>
            </form>
          </div>
        </div>

        <!-- VIEW MODAL -->
        <div id="modal-view" class="modal-overlay" role="dialog">
          <div class="modal-box">
            <div class="modal-header">
              <h3><i class="fa-regular fa-eye"></i> Schedule Details</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <div class="detail-list">
              <div class="detail-item"><span class="detail-label">Days of Week</span><span class="detail-value" id="view-sch-days"></span></div>
              <div class="detail-item"><span class="detail-label">Departure Time</span><span class="detail-value" id="view-sch-time"></span></div>
              <div class="detail-item"><span class="detail-label">Assigned Bus</span><span class="detail-value" id="view-sch-bus"></span></div>
              <div class="detail-item"><span class="detail-label">Route</span><span class="detail-value" id="view-sch-route"></span></div>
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
              <h3><i class="fa-solid fa-trash"></i> Delete Schedule</h3>
              <button type="button" class="modal-close" style="background:none;border:none;cursor:pointer;" onclick="closeModals()">&times;</button>
            </div>
            <form action="schedules.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
              <input type="hidden" name="action" value="delete" />
              <input type="hidden" name="id" id="del-sch-id" />
              <div class="modal-body-text">
                <p>Are you sure you want to delete the <strong id="del-sch-name"></strong> schedule?</p>
                <p class="text-danger-note">Students with active seat reservations on this trip will be notified.</p>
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
