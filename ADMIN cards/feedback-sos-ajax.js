/**
 * AJAX & Modal Script for Feedback & SOS Alerts (admin/feedback-sos-ajax.js)
 * Connects to ../api/admin/feedback-sos.php for live JSON detail fetch.
 */

function closeModals() {
  document.querySelectorAll('.modal-overlay').forEach(function (m) { m.classList.remove('is-open'); });
}

function openModal(id) {
  closeModals();
  document.getElementById(id).classList.add('is-open');
}

function openEditIssue(fb) {
  document.getElementById('edit-fb-id').value = fb.id;
  document.getElementById('edit-issue-cat').value = fb.category;
  document.getElementById('edit-issue-status').value = fb.status;
  document.getElementById('edit-issue-note').value = fb.resolution_note || '';
  openModal('modal-edit');
}

async function openViewIssue(fb) {
  let item = fb;
  try {
    const res = await fetch('../api/admin/feedback-sos.php?id=' + encodeURIComponent(fb.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-fb-user').textContent = item.submitted_by_name + ' (' + item.submitted_by_email + ')';
  document.getElementById('view-fb-cat').textContent = item.category;
  document.getElementById('view-fb-loc').textContent = item.bus_number + ' · ' + item.location;
  document.getElementById('view-fb-desc').textContent = item.description;
  document.getElementById('view-fb-status').textContent = item.status;
  document.getElementById('view-fb-note').textContent = item.resolution_note || 'Pending review';
  openModal('modal-view');
}

function openDeleteIssue(id, name) {
  document.getElementById('del-fb-id').value = id;
  document.getElementById('del-fb-name').textContent = name;
  openModal('modal-delete');
}
