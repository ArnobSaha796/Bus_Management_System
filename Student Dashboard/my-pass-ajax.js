/**
 * AJAX Live Status Sync for My Bus Pass Receipt (student/my-pass-ajax.js)
 * Polls ../api/student/my-pass.php so admin approvals update live without reload.
 */

async function syncMyPassStatus() {
  const card = document.getElementById('pass-receipt-card');
  if (!card) return;

  try {
    const res = await fetch('../api/student/my-pass.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.hasPass || !json.data) return;

    const p = json.data;
    let bg = '#198754';
    let label = 'Active Pass';
    if (p.status === 'Pending') {
      bg = '#d97706';
      label = 'Pending Admin Approval';
    } else if (p.status === 'Declined') {
      bg = '#dc3545';
      label = 'Pass Declined';
    }

    document.getElementById('pass-header-bar').style.backgroundColor = bg;
    document.getElementById('pass-header-label').textContent = label;
    document.getElementById('pass-header-icon').className = 'fa-solid fa-' + (p.status === 'Approved' ? 'check' : 'clock');
    document.getElementById('pass-status-badge').style.backgroundColor = bg;
    document.getElementById('pass-status-badge').textContent = p.status;
  } catch (_e) {}
}

document.addEventListener('DOMContentLoaded', function () {
  syncMyPassStatus();
  setInterval(syncMyPassStatus, 20000);
});
