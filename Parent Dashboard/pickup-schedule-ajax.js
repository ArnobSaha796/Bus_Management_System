/**
 * AJAX Live Sync Script for Pickup & Schedule Card (parent/pickup-schedule-ajax.js)
 * Polls ../api/parent/pickup-schedule.php in JSON format.
 */

async function syncPickupScheduleCard() {
  try {
    const res = await fetch('../api/parent/pickup-schedule.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data || !json.data.student) return;

    const el = document.getElementById('ps-boarding-point');
    if (el) el.textContent = json.data.student.pickup_point || 'Mirpur 12 Metro Station';
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', syncPickupScheduleCard);
