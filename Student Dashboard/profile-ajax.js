/**
 * AJAX Student Profile Save Script (student/profile-ajax.js)
 * Connects to ../api/student/profile.php in JSON format.
 */

document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('student-profile-form');
  const flashEl = document.getElementById('profile-flash');
  if (!form) return;

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const btn = form.querySelector('button[type="submit"]');
    const payload = Object.fromEntries(new FormData(form).entries());

    btn.disabled = true;
    try {
      const res = await fetch('../api/student/profile.php', {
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
        flashEl.textContent = json.message || 'Profile saved.';
      }
      if (json.success) {
        const stuId = document.getElementById('student-id').value;
        const titleEl = document.getElementById('profile-display-title');
        if (titleEl) titleEl.textContent = json.name + ' (' + stuId + ')';
        const sidebarEmail = document.querySelector('.user-email');
        if (sidebarEmail) sidebarEmail.textContent = json.email;
      }
    } catch (_err) {
      form.submit();
      return;
    }
    btn.disabled = false;
  });
});
