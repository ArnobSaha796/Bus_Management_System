/**
 * AJAX Live Bus Tracking Switcher (student/live-tracking-ajax.js)
 * Connects to ../api/student/live-tracking.php?bus=... in JSON format.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

async function fetchLiveBusTelemetry(busNumber) {
  try {
    const res = await fetch('../api/student/live-tracking.php?bus=' + encodeURIComponent(busNumber));
    const json = await res.json();
    if (!json.success) return;

    document.getElementById('track-bus-heading').textContent = json.selectedBus + ' (' + json.routeName + ')';
    document.getElementById('track-driver-meta').innerHTML =
      'Driver: ' + escapeHtml(json.driverName) +
      ' &bull; Contact: ' + escapeHtml(json.driverPhone) +
      ' &bull; Pickup: ' + escapeHtml(json.pickupPoint);
    document.getElementById('track-eta-val').textContent = json.eta;

    const stops = Array.isArray(json.routeStops) ? json.routeStops : [];
    const activeIdx = Number(json.activeIndex || 0);
    const grid = document.getElementById('track-stops-grid');
    if (grid && stops.length > 0) {
      grid.style.gridTemplateColumns = 'repeat(' + stops.length + ', 1fr)';
      grid.innerHTML = stops.map(function (stop, idx) {
        let cls = '';
        let label = 'Upcoming';
        if (idx < activeIdx) {
          cls = 'completed';
          label = 'Departed';
        } else if (idx === activeIdx) {
          cls = 'active';
          label = 'Current Location';
        } else if (idx === stops.length - 1) {
          label = 'Destination';
        }
        const num = String(idx + 1).padStart(2, '0');
        return (
          '<div class="stop-card ' + cls + '">' +
            '<span class="stop-status">' + label + '</span>' +
            '<strong>' + num + '. ' + escapeHtml(stop) + '</strong>' +
          '</div>'
        );
      }).join('');
    }
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', function () {
  const select = document.getElementById('bus-select');
  if (!select) return;
  select.addEventListener('change', function () {
    fetchLiveBusTelemetry(select.value);
  });
});
