/**
 * AJAX Live Sync Script for Transport Office Card (parent/transport-office-ajax.js)
 * Polls ../api/parent/transport-office.php in JSON format.
 */

async function syncTransportOfficeCard() {
  try {
    const res = await fetch('../api/parent/transport-office.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const bus = json.data.bus || {};
    const drv = json.data.driver || {};
    const setText = function (id, val) {
      const el = document.getElementById(id);
      if (el && val != null) el.textContent = val;
    };

    setText('to-bus-number', bus.bus_number);
    setText('to-driver-phone', drv.phone);
    setText('to-driver-name', drv.full_name);
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', syncTransportOfficeCard);
