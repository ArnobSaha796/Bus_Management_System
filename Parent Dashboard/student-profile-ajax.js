/**
 * AJAX Live Sync Script for Student Profile Card (parent/student-profile-ajax.js)
 * Polls ../api/parent/student-profile.php in JSON format.
 */

async function syncStudentProfileCard() {
  try {
    const res = await fetch('../api/parent/student-profile.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const st = json.data.student || {};
    const pass = json.data.pass || null;
    const setText = function (id, val) {
      const el = document.getElementById(id);
      if (el && val != null) el.textContent = val;
    };

    setText('card-stu-name', st.full_name);
    setText('card-stu-id', st.student_id);
    setText('card-travel-status', st.travel_status || 'Onboard · In Transit');
    setText('card-pickup', st.pickup_point || 'Kuril');
    setText('card-pass-status', pass ? (pass.status + (pass.status === 'Approved' ? ' ✓' : '')) : 'Not Issued');
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', function () {
  syncStudentProfileCard();
  setInterval(syncStudentProfileCard, 25000);
});
