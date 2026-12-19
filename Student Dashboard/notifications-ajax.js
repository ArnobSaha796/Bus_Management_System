/**
 * AJAX Mark Notification Read Script (student/notifications-ajax.js)
 * Connects to ../api/student/notifications.php without full page reload.
 */

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.mark-read-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const payload = Object.fromEntries(new FormData(form).entries());
      try {
        const res = await fetch('../api/student/notifications.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': payload.csrf_token
          },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (json.success) {
          const item = form.closest('.notif-item');
          if (item) {
            item.classList.remove('unread');
            const typeEl = item.querySelector('.notif-type');
            if (typeEl) {
              typeEl.textContent = typeEl.textContent.replace(' • Unread', '');
            }
          }
          form.remove();
        }
      } catch (_err) {
        form.submit();
      }
    });
  });
});
