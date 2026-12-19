/**
 * AJAX & Modal Script for Registered Buses (admin/buses-ajax.js)
 * Connects to ../api/admin/buses.php for live JSON search & detail fetch.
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

function openEditBus(bus) {
  document.getElementById('edit-bus-id').value = bus.id;
  document.getElementById('edit-bus-no').value = bus.bus_number;
  document.getElementById('edit-plate').value = bus.plate_number;
  document.getElementById('edit-seats').value = bus.seat_capacity;
  document.getElementById('edit-status').value = bus.status;
  openModal('modal-edit');
}

async function openViewBus(bus) {
  let item = bus;
  try {
    const res = await fetch('../api/admin/buses.php?id=' + encodeURIComponent(bus.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-bus-no').textContent = item.bus_number;
  document.getElementById('view-bus-plate').textContent = item.plate_number;
  document.getElementById('view-bus-seats').textContent = item.seat_capacity + ' Seats (' + (item.reserved_seats || 0) + ' Reserved)';
  document.getElementById('view-bus-status').textContent = item.status;
  openModal('modal-view');
}

function openDeleteBus(id, name) {
  document.getElementById('del-bus-id').value = id;
  document.getElementById('del-bus-name').textContent = name;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-bus-search');
  const tbody = document.getElementById('buses-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/buses.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (bus) {
        const badge = bus.status === 'Maintenance'
          ? 'badge-status-maintenance'
          : (bus.status === 'Inactive' ? 'badge-status-inactive' : 'badge-status-active');
        const safeJson = escapeHtml(JSON.stringify(bus));
        return (
          '<tr>' +
            '<td class="fw-bold">' + escapeHtml(bus.bus_number) + '</td>' +
            '<td>' + escapeHtml(bus.plate_number) + '</td>' +
            '<td class="text-center"><span class="badge-capacity">' + Number(bus.seat_capacity) + ' Seats</span></td>' +
            '<td class="text-center"><span class="' + badge + '">' + escapeHtml(bus.status) + '</span></td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Bus" onclick="openEditBus(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Bus" onclick="openViewBus(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Bus" onclick="openDeleteBus(' + Number(bus.id) + ', ' + escapeHtml(JSON.stringify(bus.bus_number)) + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
