/**
 * AJAX & Modal Script for Pending Pass Requests (admin/pending-passes-ajax.js)
 * Connects to ../api/admin/pending-passes.php for live JSON detail fetch.
 */

function closeModals() {
  document.querySelectorAll('.modal-overlay').forEach(function (m) { m.classList.remove('is-open'); });
}

function openModal(id) {
  closeModals();
  document.getElementById(id).classList.add('is-open');
}

function openEditPass(p) {
  document.getElementById('edit-pass-id').value = p.id;
  document.getElementById('edit-email').value = p.student_email;
  document.getElementById('edit-pass-type').value = p.pass_type;
  document.getElementById('edit-price').value = p.price;
  document.getElementById('edit-payment').value = Number(p.payment_verified) ? '1' : '0';
  document.getElementById('edit-approval').value = p.status;
  openModal('modal-edit');
}

async function openViewPass(p) {
  let item = p;
  try {
    const res = await fetch('../api/admin/pending-passes.php?id=' + encodeURIComponent(p.id));
    const json = await res.json();
    if (json.success && json.data) item = json.data;
  } catch (_e) {}

  document.getElementById('view-pass-name').textContent = item.student_name;
  document.getElementById('view-pass-email').textContent = item.student_email;
  document.getElementById('view-pass-bus').textContent = item.bus_number;
  document.getElementById('view-pass-type').textContent = item.pass_type + ' · Valid ' + item.valid_until;
  document.getElementById('view-pass-trx').textContent = item.price + ' · ' + item.trx_id;
  document.getElementById('view-pass-status').textContent = item.status;
  openModal('modal-view');
}

function openDeletePass(id, email) {
  document.getElementById('del-pass-id').value = id;
  document.getElementById('del-pass-email').textContent = email;
  openModal('modal-delete');
}
