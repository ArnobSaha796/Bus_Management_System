/**
 * AJAX Live Sync Script for Travel Status Card (parent/travel-status-ajax.js)
 * Polls ../api/parent/travel-status.php in JSON format.
 */

async function syncTravelStatusCard() {
  try {
    const res = await fetch('../api/parent/travel-status.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const st = json.data.student || {};
    const pass = json.data.pass || null;
    const setText = function (id, val) {
      const el = document.getElementById(id);
      if (el && val != null) el.textContent = val;
    };

    setText('ts-status-text', st.travel_status || 'In Transit to AIUB Campus');
    setText('ts-pass-meta', pass && pass.status === 'Approved' ? 'Pass Verified' : (pass ? pass.status : 'Pending'));
    setText('ts-pass-code', pass ? pass.pass_code : 'Not Issued');
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', function () {
  syncTravelStatusCard();
  setInterval(syncTravelStatusCard, 25000);
});
