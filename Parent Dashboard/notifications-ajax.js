/**
 * AJAX Live Sync Script for Parent Alerts Card (parent/notifications-ajax.js)
 * Polls ../api/parent/notifications.php in JSON format.
 */

function escapeHtml(val) {
  return String(val == null ? '' : val)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

async function syncParentNotificationsCard() {
  try {
    const res = await fetch('../api/parent/notifications.php', { headers: { 'Accept': 'application/json' } });
    const json = await res.json();
    if (!json.success || !json.data) return;

    const countEl = document.getElementById('pn-unread-count');
    if (countEl) countEl.textContent = Number(json.data.unreadCount || 0) + ' Unread';

    const listEl = document.getElementById('pn-alert-list');
    if (listEl && Array.isArray(json.data.notifications)) {
      listEl.innerHTML = json.data.notifications.map(function (n) {
        const unreadCls = Number(n.is_unread) === 1 ? 'unread' : '';
        return (
          '<li class="alert-item ' + unreadCls + '">' +
            '<div class="alert-top">' +
              '<strong class="alert-title">' + escapeHtml(n.title) + '</strong>' +
              '<span class="alert-time mono">' + escapeHtml(n.sent_time) + '</span>' +
            '</div>' +
            '<p class="alert-desc">' + escapeHtml(n.message) + '</p>' +
          '</li>'
        );
      }).join('');
    }
  } catch (_err) {}
}

document.addEventListener('DOMContentLoaded', function () {
  syncParentNotificationsCard();
  setInterval(syncParentNotificationsCard, 25000);
});
