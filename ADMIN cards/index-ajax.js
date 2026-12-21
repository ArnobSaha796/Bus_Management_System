/**
 * AJAX JSON Live Stats Refresher — Admin Part 1 (Operations & Approvals)
 * Owner: Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)
 */

async function refreshAdminDashboardStats() {
  try {
    const response = await fetch('../api/admin/index.php', { headers: { 'Accept': 'application/json' } });
    const json = await response.json();
    if (!json.success || !json.data) return;

    const d = json.data;
    const setPill = function (key, text, tone) {
      const el = document.querySelector('[data-stat="' + key + '"]');
      if (!el) return;
      el.textContent = text;
      el.classList.remove('is-warning', 'is-alert');
      if (tone === 'warning') el.classList.add('is-warning');
      if (tone === 'alert') el.classList.add('is-alert');
    };

    setPill('passes', d.pendingPasses + ' Pending · ' + d.totalPasses + ' Total', d.pendingPasses > 0 ? 'warning' : '');
    if (typeof d.activeBuses !== 'undefined') {
      setPill('buses', d.activeBuses + ' Active · ' + d.totalBuses + ' Registered', '');
      setPill('drivers', d.totalDrivers + ' Assigned Drivers', '');
      setPill('routes', d.totalRoutes + ' Active Routes', '');
      setPill('pickupPoints', d.totalPickups + ' Designated Stops', '');
      setPill('schedules', d.totalScheds + ' Scheduled Trips', '');
    }
    setPill('accounts', d.pendingAccs + ' Pending · ' + d.totalAccs + ' Accounts', d.pendingAccs > 0 ? 'warning' : '');
    setPill('notifications', d.totalNotifs + ' Broadcasts Logged', '');
    setPill(
      'feedback',
      d.urgentSos > 0 ? (d.urgentSos + ' Urgent SOS · ' + d.openIssues + ' Open') : (d.openIssues + ' Open · ' + d.totalFeedback + ' Total'),
      d.urgentSos > 0 ? 'alert' : (d.openIssues > 0 ? 'warning' : '')
    );
  } catch (_err) {
    // Keep server-rendered counts if offline
  }
}

document.addEventListener('DOMContentLoaded', function () {
  refreshAdminDashboardStats();
  setInterval(refreshAdminDashboardStats, 25000);
});
