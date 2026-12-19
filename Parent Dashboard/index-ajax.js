/**
 * AJAX Live Sync Script for Parent Dashboard (parent/index-ajax.js)
 * Polls ../api/parent/index.php in JSON format to keep student status,
 * bus telemetry, and arrival/departure alerts synchronized live.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

async function refreshParentDashboard() {
  try {
    const res = await fetch('../api/parent/index.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const d = json.data;
    const st = d.student || {};
    const bus = d.bus || {};
    const drv = d.driver || {};
    const pass = d.pass || null;

    const setText = function (id, text) {
      const el = document.getElementById(id);
      if (el && text != null) el.textContent = text;
    };

    setText('par-stu-name', st.full_name);
    setText('par-stu-id', st.student_id);
    setText('par-travel-status', st.travel_status || 'Onboard · In Transit');
    setText('par-pickup-point', st.pickup_point || 'Kuril');
    setText('par-pass-until', pass ? pass.valid_until : 'N/A');
    setText('par-bus-number', bus.bus_number);
    setText('par-bus-seats', (bus.reserved_seats || 0) + '/' + (bus.seat_capacity || 40) + ' Seats Occupied');
    setText('par-driver-name', drv.full_name);
    setText('par-bus-status-meta', 'Status: ' + (bus.status || 'Active') + ' · Progress: 50%');
    setText('par-unread-count', Number(d.unreadCount || 0) + ' Unread');

    const passStatusEl = document.getElementById('par-pass-status');
    if (passStatusEl) {
      const active = pass && pass.status === 'Approved';
      passStatusEl.className = active ? 'pass-status-active' : 'text-amber';
      passStatusEl.textContent = pass ? (pass.status + (active ? ' ✓' : '')) : 'Not Issued';
    }

    const alertList = document.getElementById('par-alert-list');
    if (alertList && Array.isArray(d.notifications)) {
      alertList.innerHTML = d.notifications.slice(0, 3).map(function (n) {
        const unreadCls = Number(n.is_unread) === 1 ? 'unread' : '';
        return (
          '<li class="alert-item ' + unreadCls + '">' +
            '<div class="alert-top">' +
              '<strong class="alert-title">' + escapeHtml(n.title) + '</strong>' +
              '<span class="alert-time mono">' + escapeHtml(n.sent_time) + '</span>' +
            '</div>' +
            '<p class="alert-desc">' + escapeHtml(n.message) + '</p>' +
          '</li>'
        );
      }).join('');
    }
  } catch (_err) {
    // Keep server-rendered content if offline
  }
}

document.addEventListener('DOMContentLoaded', function () {
  refreshParentDashboard();
  setInterval(refreshParentDashboard, 25000);
});
