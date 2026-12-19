/**
 * AJAX Live Sync Script for Assigned Bus Card (parent/assigned-bus-ajax.js)
 * Polls ../api/parent/assigned-bus.php in JSON format.
 */

async function syncAssignedBusCard() {
  try {
    const res = await fetch('../api/parent/assigned-bus.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const bus = json.data.bus || {};
    const drv = json.data.driver || {};
    const setText = function (id, val) {
      const el = document.getElementById(id);
      if (el && val != null) el.textContent = val;
    };

    setText('ab-bus-name', bus.bus_number);
    setText('ab-bus-seats', (bus.reserved_seats || 0) + '/' + (bus.seat_capacity || 40) + ' Seats Occupied');
    setText('ab-driver-name', drv.full_name);
    setText('ab-status-meta', 'Status: ' + (bus.status || 'Active') + ' · Progress: 50%');
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', function () {
  syncAssignedBusCard();
  setInterval(syncAssignedBusCard, 25000);
});
