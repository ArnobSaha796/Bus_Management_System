/**
 * AJAX & Modal Script for Manage Pickup Points (admin/pickup-points-ajax.js)
 * Connects to ../api/admin/pickup-points.php for live JSON search & detail fetch.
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

function openEditPoint(pt) {
  document.getElementById('edit-pt-id').value = pt.id;
  document.getElementById('edit-point-name').value = pt.name;
  document.getElementById('edit-point-desc').value = pt.description;
  document.getElementById('edit-point-route').value = pt.route_name;
  openModal('modal-edit');
}

async function openViewPoint(pt) {
  let item = pt;
  try {
    const res = await fetch('../api/admin/pickup-points.php?id=' + encodeURIComponent(pt.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-pt-name').textContent = item.name;
  document.getElementById('view-pt-desc').textContent = item.description;
  document.getElementById('view-pt-route').textContent = item.route_name;
  openModal('modal-view');
}

function openDeletePoint(id, name) {
  document.getElementById('del-pt-id').value = id;
  document.getElementById('del-pt-name').textContent = name;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-point-search');
  const tbody = document.getElementById('points-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/pickup-points.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (pt) {
        const safeJson = escapeHtml(JSON.stringify(pt));
        return (
          '<tr>' +
            '<td class="fw-bold">' + escapeHtml(pt.name) + '</td>' +
            '<td>' + escapeHtml(pt.description) + '</td>' +
            '<td>' + escapeHtml(pt.route_name) + '</td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Point" onclick="openEditPoint(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Point" onclick="openViewPoint(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Point" onclick="openDeletePoint(' + Number(pt.id) + ', ' + escapeHtml(JSON.stringify(pt.name)) + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
