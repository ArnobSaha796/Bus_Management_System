/**
 * AJAX & Modal Script for Manage Schedules (admin/schedules-ajax.js)
 * Connects to ../api/admin/schedules.php for live JSON search & detail fetch.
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

function openEditSchedule(sch) {
  document.getElementById('edit-sch-id').value = sch.id;
  document.getElementById('edit-sched-days').value = sch.days_of_week;
  document.getElementById('edit-sched-time').value = sch.departure_time;
  document.getElementById('edit-sched-bus').value = sch.bus_number;
  document.getElementById('edit-sched-route').value = sch.route_name;
  openModal('modal-edit');
}

async function openViewSchedule(sch) {
  let item = sch;
  try {
    const res = await fetch('../api/admin/schedules.php?id=' + encodeURIComponent(sch.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-sch-days').textContent = item.days_of_week;
  document.getElementById('view-sch-time').textContent = item.departure_time;
  document.getElementById('view-sch-bus').textContent = item.bus_number;
  document.getElementById('view-sch-route').textContent = item.route_name;
  openModal('modal-view');
}

function openDeleteSchedule(id, label) {
  document.getElementById('del-sch-id').value = id;
  document.getElementById('del-sch-name').textContent = label;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-schedule-search');
  const tbody = document.getElementById('schedules-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/schedules.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (sch) {
        const safeJson = escapeHtml(JSON.stringify(sch));
        const delLabel = escapeHtml(JSON.stringify(sch.departure_time + ' (' + sch.bus_number + ')'));
        return (
          '<tr>' +
            '<td class="days-cell"><i class="fa-solid fa-calendar-days"></i> ' + escapeHtml(sch.days_of_week) + '</td>' +
            '<td class="time-cell">' + escapeHtml(sch.departure_time) + '</td>' +
            '<td><span class="bus-link">' + escapeHtml(sch.bus_number) + '</span></td>' +
            '<td class="route-text">' + escapeHtml(sch.route_name) + '</td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Schedule" onclick="openEditSchedule(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Schedule" onclick="openViewSchedule(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Schedule" onclick="openDeleteSchedule(' + Number(sch.id) + ', ' + delLabel + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
