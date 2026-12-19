/**
 * AJAX Live Sync Script for Parent Layout Page (parent/layout-ajax.js)
 * Fetches linked student ID from ../api/parent/layout.php in JSON format.
 */

async function syncParentLayoutInfo() {
  try {
    const res = await fetch('../api/parent/layout.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data || !json.data.student) return;

    const el = document.getElementById('layout-student-id');
    if (el) el.textContent = json.data.student.student_id || 'N/A';
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', syncParentLayoutInfo);
