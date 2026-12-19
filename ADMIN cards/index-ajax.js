/**
 * AJAX JSON Live Stats Refresher — Admin Part 2 (Fleet & Scheduling)
 * Owner: Md. Shahriar Kabir Seium (ID: 23-55092-3)
 */

async function refreshAdminDashboardStats() {
  try {
    const response = await fetch('../api/admin/index.php', { headers: { 'Accept': 'application/json' } });
    const json = await response.json();
    if (!json.success || !json.data) return;

    const d = json.data;
    const setPill = function (key, text) {
      const el = document.querySelector('[data-stat="' + key + '"]');
      if (!el) return;
      el.textContent = text;
    };

    setPill('buses', d.activeBuses + ' Active · ' + d.totalBuses + ' Registered');
    setPill('drivers', d.totalDrivers + ' Assigned Drivers');
    setPill('routes', d.totalRoutes + ' Active Routes');
    setPill('pickupPoints', d.totalPickups + ' Designated Stops');
    setPill('schedules', d.totalScheds + ' Scheduled Trips');
  } catch (_err) {
    // Keep server-rendered counts if offline
  }
}

document.addEventListener('DOMContentLoaded', function () {
  refreshAdminDashboardStats();
  setInterval(refreshAdminDashboardStats, 25000);
});
