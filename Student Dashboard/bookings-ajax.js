/**
 * AJAX Cancel Booking Script (student/bookings-ajax.js)
 * Connects to ../api/student/bookings.php to cancel seat bookings without reload.
 */

document.addEventListener('DOMContentLoaded', function () {
  const flashEl = document.getElementById('bookings-flash');
  document.querySelectorAll('.cancel-booking-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const payload = Object.fromEntries(new FormData(form).entries());
      try {
        const res = await fetch('../api/student/bookings.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': payload.csrf_token
          },
          body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (json.success) {
          const row = form.closest('tr');
          if (row) {
            const badge = row.querySelector('.bms-badge');
            if (badge) {
              badge.className = 'bms-badge bms-badge-danger';
              badge.textContent = 'Cancelled';
            }
            form.outerHTML = '<span style="color:#94a3b8;font-size:12px;">Cancelled</span>';
          }
          if (flashEl) {
            flashEl.style.display = 'block';
            flashEl.className = 'bms-flash bms-flash-success';
            flashEl.textContent = json.message;
          }
        }
      } catch (_err) {
        form.submit();
      }
    });
  });
});
