/**
 * AJAX SOS & Feedback Submission Script (student/feedback-sos-ajax.js)
 * Connects to ../api/student/feedback-sos.php in JSON format.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

document.addEventListener('DOMContentLoaded', function () {
  const flashEl = document.getElementById('support-flash');
  const recentSection = document.getElementById('recent-reports-section');
  const recentList = document.getElementById('recent-reports-list');

  document.querySelectorAll('.support-ajax-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const payload = Object.fromEntries(new FormData(form).entries());

      btn.disabled = true;
      try {
        const res = await fetch('../api/student/feedback-sos.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': payload.csrf_token
          },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (flashEl) {
          flashEl.style.display = 'block';
          flashEl.className = 'bms-flash ' + (json.success ? 'bms-flash-success' : 'bms-flash-error');
          flashEl.textContent = json.message || 'Action processed.';
        }
        if (json.success && Array.isArray(json.recent) && recentSection && recentList) {
          recentSection.style.display = 'block';
          recentList.innerHTML = json.recent.map(function (r) {
            const badge = r.status === 'Resolved'
              ? 'bms-badge-success'
              : (r.status === 'Urgent' ? 'bms-badge-danger' : 'bms-badge-warning');
            return (
              '<div style="padding:12px 0;border-top:1px solid #f1f5f9;display:flex;justify-content:space-between;gap:12px;align-items:flex-start;">' +
                '<div>' +
                  '<strong style="font-size:13.5px;color:#0f172a;">' + escapeHtml(r.category) + ' · ' + escapeHtml(r.bus_number) + ' (' + escapeHtml(r.location) + ')</strong>' +
                  '<p style="margin:4px 0 0;font-size:13px;color:#475569;">' + escapeHtml(r.description) + '</p>' +
                '</div>' +
                '<span class="bms-badge ' + badge + '">' + escapeHtml(r.status) + '</span>' +
              '</div>'
            );
          }).join('');
          if (payload.action === 'feedback') {
            form.querySelector('#subject').value = '';
            form.querySelector('#description').value = '';
          }
        }
      } catch (_err) {
        form.submit();
        return;
      }
      btn.disabled = false;
    });
  });
});
