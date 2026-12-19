/**
 * AJAX & Modal Script for Student & Parent Accounts (admin/students-parents-ajax.js)
 * Connects to ../api/admin/students-parents.php for live JSON detail fetch.
 */

function closeModals() {
  document.querySelectorAll('.modal-overlay').forEach(function (m) { m.classList.remove('is-open'); });
}

function openModal(id) {
  closeModals();
  document.getElementById(id).classList.add('is-open');
}

function openEditAcc(s) {
  document.getElementById('edit-acc-id').value = s.id;
  document.getElementById('edit-stu-name').value = s.full_name;
  document.getElementById('edit-stu-id').value = s.student_id;
  document.getElementById('edit-parent-name').value = s.guardian_name || '';
  document.getElementById('edit-acc-status').value = s.status;
  openModal('modal-edit');
}

async function openViewAcc(s) {
  let item = s;
  try {
    const res = await fetch('../api/admin/students-parents.php?id=' + encodeURIComponent(s.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-acc-name').textContent = item.full_name + ' (' + item.student_id + ')';
  document.getElementById('view-acc-dept').textContent = item.department || '';
  document.getElementById('view-acc-bus').textContent = (item.assigned_bus || 'Unassigned') + ' · ' + (item.pickup_point || '');
  document.getElementById('view-acc-parent').textContent = (item.guardian_name || 'Unlinked') + ' (' + (item.guardian_phone || '') + ')';
  document.getElementById('view-acc-status').textContent = item.status;
  openModal('modal-view');
}

function openDeleteAcc(id, label) {
  document.getElementById('del-acc-id').value = id;
  document.getElementById('del-acc-name').textContent = label;
  openModal('modal-delete');
}
