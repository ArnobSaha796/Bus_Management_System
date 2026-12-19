/**
 * AJAX & Modal Script for Notifications & Reports (admin/notifications-reports-ajax.js)
 * Connects to ../api/admin/notifications-reports.php for live JSON search & detail fetch.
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

function openEditNotif(n) {
  document.getElementById('edit-notif-id').value = n.id;
  document.getElementById('edit-notif-title').value = n.title;
  document.getElementById('edit-notif-target').value = n.audience;
  document.getElementById('edit-notif-type').value = n.alert_type;
  document.getElementById('edit-notif-msg').value = n.message;
  openModal('modal-edit');
}

async function openViewNotif(n) {
  let item = n;
  try {
    const res = await fetch('../api/admin/notifications-reports.php?id=' + encodeURIComponent(n.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-notif-title').textContent = item.title;
  document.getElementById('view-notif-aud').textContent = item.audience;
  document.getElementById('view-notif-type').textContent = item.alert_type;
  document.getElementById('view-notif-del').textContent = item.delivery_status;
  document.getElementById('view-notif-msg').textContent = item.message;
  openModal('modal-view');
}

function openDeleteNotif(id, title) {
  document.getElementById('del-notif-id').value = id;
  document.getElementById('del-notif-title').textContent = title;
  openModal('modal-delete');
}

document.addEventListener('DOMContentLoaded', function () {
  const searchInput = document.getElementById('ajax-notif-search');
  const tbody = document.getElementById('notifs-tbody');
  if (!searchInput || !tbody) return;

  searchInput.addEventListener('input', async function () {
    const q = searchInput.value.trim();
    try {
      const res = await fetch('../api/admin/notifications-reports.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      tbody.innerHTML = json.data.map(function (n) {
        const badgeClass = n.alert_type === 'Arrival Alert'
          ? 'badge-arrival'
          : (n.alert_type === 'Departure Alert' ? 'badge-departure' : 'badge-announcement');
        const safeJson = escapeHtml(JSON.stringify(n));
        return (
          '<tr>' +
            '<td><div class="cell-stack">' +
              '<span class="primary-text">' + escapeHtml(n.title) + '</span>' +
              '<span class="sub-text">' + escapeHtml(n.message) + '</span>' +
            '</div></td>' +
            '<td>' + escapeHtml(n.audience) + '</td>' +
            '<td><span class="badge-type ' + badgeClass + '">' + escapeHtml(n.alert_type) + '</span></td>' +
            '<td>' + escapeHtml(n.sent_time) + '</td>' +
            '<td class="text-right"><div class="icon-actions">' +
              '<button type="button" class="btn-icon btn-icon-edit" title="Edit Notification" onclick="openEditNotif(' + safeJson + ')"><i class="fa-regular fa-pen-to-square"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-view" title="View Notification" onclick="openViewNotif(' + safeJson + ')"><i class="fa-regular fa-eye"></i></button>' +
              '<button type="button" class="btn-icon btn-icon-delete" title="Delete Notification" onclick="openDeleteNotif(' + Number(n.id) + ', ' + escapeHtml(JSON.stringify(n.title)) + ')"><i class="fa-solid fa-trash"></i></button>' +
            '</div></td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
