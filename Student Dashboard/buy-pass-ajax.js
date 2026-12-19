/**
 * AJAX Script for Buy Bus Pass (student/buy-pass-ajax.js)
 * Submits selected pass purchase via JSON API ../api/student/buy-pass.php.
 */

document.addEventListener('DOMContentLoaded', function () {
  const flashEl = document.getElementById('buy-pass-flash');
  document.querySelectorAll('.buy-pass-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const payload = Object.fromEntries(new FormData(form).entries());

      btn.disabled = true;
      try {
        const res = await fetch('../api/student/buy-pass.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': payload.csrf_token
          },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (json.success && json.redirect) {
          window.location.href = json.redirect;
          return;
        }
        if (flashEl) {
          flashEl.style.display = 'block';
          flashEl.className = 'bms-flash bms-flash-error';
          flashEl.textContent = json.message || 'Could not submit pass purchase.';
        }
      } catch (_err) {
        form.submit();
        return;
      }
      btn.disabled = false;
    });
  });
});
