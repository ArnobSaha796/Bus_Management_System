/**
 * AJAX Live Schedule Search & Modal Script (student/schedules-ajax.js)
 * Queries ../api/student/schedules.php?q=... as the student types.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function openBookModal(id, bus, route, time) {
  document.getElementById('book-schedule-id').value = id;
  document.getElementById('book-modal-desc').textContent = bus + ' · ' + route + ' (Departs ' + time + ')';
  document.getElementById('book-trip-modal').classList.add('is-open');
}

function closeBookModal() {
  document.getElementById('book-trip-modal').classList.remove('is-open');
}

document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('schedule-search-input');
  const tbody = document.getElementById('student-schedules-tbody');
  if (!input || !tbody) return;

  input.addEventListener('input', async function () {
    const q = input.value.trim();
    try {
      const res = await fetch('../api/student/schedules.php?q=' + encodeURIComponent(q));
      const json = await res.json();
      if (!json.success || !Array.isArray(json.data)) return;

      if (json.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:#64748b;padding:28px;">No matching bus schedules found.</td></tr>';
        return;
      }

      tbody.innerHTML = json.data.map(function (s) {
        const shortTime = String(s.departure_time || '').slice(0, 5);
        return (
          '<tr>' +
            '<td>' +
              '<div class="route-path">' + escapeHtml(s.route_name) + '</div>' +
              '<div class="route-time"><i class="fa-regular fa-clock"></i> ' + escapeHtml(s.days_of_week) + ' at ' + escapeHtml(shortTime) + ' (Return: ' + escapeHtml(s.return_time) + ')</div>' +
            '</td>' +
            '<td><span class="bus-code">' + escapeHtml(s.bus_number) + '</span></td>' +
            '<td class="text-right">' +
              '<button type="button" class="btn-book" style="cursor:pointer;" onclick="openBookModal(' +
                Number(s.id) + ', ' +
                escapeHtml(JSON.stringify(s.bus_number)) + ', ' +
                escapeHtml(JSON.stringify(s.route_name)) + ', ' +
                escapeHtml(JSON.stringify(shortTime)) +
              ')"><i class="fa-solid fa-check"></i> Book Trip</button>' +
            '</td>' +
          '</tr>'
        );
      }).join('');
    } catch (_err) {}
  });
});
