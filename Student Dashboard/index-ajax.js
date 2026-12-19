/**
 * AJAX Live Badge Refresher for Student Dashboard (student/index-ajax.js)
 * Connects to ../api/student/index.php in JSON format.
 */

async function refreshStudentDashboard() {
  try {
    const res = await fetch('../api/student/index.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.summary) return;

    const s = json.summary;
    const st = json.student || {};

    const passEl = document.getElementById('stat-my-pass');
    if (passEl) {
      passEl.textContent = s.latestPass ? (s.latestPass.pass_type + ' · ' + s.latestPass.status) : 'No Pass Active';
      passEl.classList.toggle('is-warning', !!(s.latestPass && s.latestPass.status === 'Pending'));
    }

    const schEl = document.getElementById('stat-schedules');
    if (schEl) schEl.textContent = s.scheduleCount + ' Active Schedules';

    const bkEl = document.getElementById('stat-bookings');
    if (bkEl) bkEl.textContent = s.activeBookings + ' Confirmed Trip' + (s.activeBookings === 1 ? '' : 's');

    const busEl = document.getElementById('stat-bus');
    if (busEl) busEl.textContent = 'Bus: ' + (st.assigned_bus || 'Unassigned');

    const notEl = document.getElementById('stat-notifications');
    if (notEl) {
      notEl.textContent = s.unreadAlerts + ' Unread Alert' + (s.unreadAlerts === 1 ? '' : 's');
      notEl.classList.toggle('is-warning', s.unreadAlerts > 0);
    }

    const pickEl = document.getElementById('stat-pickup');
    if (pickEl) pickEl.textContent = st.pickup_point || 'Set Pickup Point';
  } catch (_e) {}
}

document.addEventListener('DOMContentLoaded', function () {
  refreshStudentDashboard();
  setInterval(refreshStudentDashboard, 25000);
});
