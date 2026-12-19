/**
 * AJAX & Modal Script for Manage Routes (admin/routes-ajax.js)
 * Connects to ../api/admin/routes.php for live JSON search & detail fetch.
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

function openEditRoute(rt) {
  document.getElementById('edit-rt-id').value = rt.id;
  document.getElementById('edit-route-name').value = rt.name;
  document.getElementById('edit-start').value = rt.start_point;
  document.getElementById('edit-end').value = rt.end_point;
  document.getElementById('edit-stops').value = rt.stops;
  openModal('modal-edit');
}

async function openViewRoute(rt) {
  let item = rt;
  try {
    const res = await fetch('../api/admin/routes.php?id=' + encodeURIComponent(rt.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-rt-name').textContent = item.name;
  document.getElementById('view-rt-start').textContent = item.start_point;
  document.getElementById('view-rt-end').textContent = item.end_point;
  document.getElementById('view-rt-stops').textContent = item.stops;
  openModal('modal-view');
}

function openDeleteRoute(id, name) {
  document.getElementById('del-rt-id').value = id;
  document.getElementById('del-rt-name').textContent = name;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-route-search');
  const tbody = document.getElementById('routes-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/routes.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (rt) {
        const stopCount = rt.stops ? rt.stops.split(',').map(function (s) { return s.trim(); }).filter(Boolean).length : 0;
        const safeJson = escapeHtml(JSON.stringify(rt));
        return (
          '<tr>' +
            '<td class="fw-bold">' + escapeHtml(rt.name) + '</td>' +
            '<td>' + escapeHtml(rt.start_point) + '</td>' +
            '<td>' + escapeHtml(rt.end_point) + '</td>' +
            '<td>' + stopCount + ' Stops</td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Route" onclick="openEditRoute(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Route" onclick="openViewRoute(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Route" onclick="openDeleteRoute(' + Number(rt.id) + ', ' + escapeHtml(JSON.stringify(rt.name)) + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
