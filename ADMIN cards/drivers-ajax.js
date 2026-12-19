/**
 * AJAX & Modal Script for Manage Drivers (admin/drivers-ajax.js)
 * Connects to ../api/admin/drivers.php for live JSON search & detail fetch.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function closeModals() {
  document.querySelectorAll('.modal-overlay').forEach(function (m) { m.classList.remove('is-open'); });
}

function openModal(id) {
  closeModals();
  document.getElementById(id).classList.add('is-open');
}

function openEditDriver(drv) {
  document.getElementById('edit-drv-id').value = drv.id;
  document.getElementById('edit-driver-name').value = drv.full_name;
  document.getElementById('edit-driver-phone').value = drv.phone;
  document.getElementById('edit-driver-license').value = drv.license_number;
  document.getElementById('edit-driver-bus').value = drv.assigned_bus;
  openModal('modal-edit');
}

async function openViewDriver(drv) {
  let item = drv;
  try {
    const res = await fetch('../api/admin/drivers.php?id=' + encodeURIComponent(drv.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-drv-name').textContent = item.full_name;
  document.getElementById('view-drv-phone').textContent = item.phone;
  document.getElementById('view-drv-lic').textContent = item.license_number;
  document.getElementById('view-drv-bus').textContent = item.assigned_bus;
  openModal('modal-view');
}

function openDeleteDriver(id, name) {
  document.getElementById('del-drv-id').value = id;
  document.getElementById('del-drv-name').textContent = name;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-driver-search');
  const tbody = document.getElementById('drivers-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/drivers.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (drv) {
        const safeJson = escapeHtml(JSON.stringify(drv));
        return (
          '<tr>' +
            '<td class="fw-bold">' + escapeHtml(drv.full_name) + '</td>' +
            '<td>' + escapeHtml(drv.phone) + '</td>' +
            '<td>' + escapeHtml(drv.license_number) + '</td>' +
            '<td><span class="bus-link">' + escapeHtml(drv.assigned_bus) + '</span></td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Driver" onclick="openEditDriver(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Driver" onclick="openViewDriver(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Driver" onclick="openDeleteDriver(' + Number(drv.id) + ', ' + escapeHtml(JSON.stringify(drv.full_name)) + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
