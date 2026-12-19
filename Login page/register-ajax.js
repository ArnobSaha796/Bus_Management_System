/**
 * AJAX & UI Script for register.php (register-ajax.js)
 * Features:
 *  1. Role tab switching (Student / Parent / Admin)
 *  2. Live AJAX JSON check on Student ID (../api/login/register.php?check_student_id=...)
 *     - Alerts Student if an ID is already registered
 *     - Auto-fills Linked Student Name on the Parent tab from MySQL!
 *  3. Asynchronous JSON registration submission via fetch()
 */

const REG_NOTICES = {
  student: '<strong>Student Registration:</strong> Register with your AIUB university credentials. Your account will become active after Administrator approval.',
  parent: '<strong>Parent / Guardian Registration:</strong> Link your account to your child’s AIUB Student ID to monitor their assigned bus and live status.',
  admin: '<strong>Administrator Registration:</strong> Authorized AIUB Office of Transport staff registration.'
};

function switchRegRole(role) {
  ['student', 'parent', 'admin'].forEach(function (r) {
    document.getElementById('tab-' + r).classList.toggle('active', r === role);
    document.getElementById('form-' + r).classList.toggle('hidden', r !== role);
  });
  document.getElementById('reg-role-notice').innerHTML = REG_NOTICES[role] || REG_NOTICES.student;
}

document.addEventListener('DOMContentLoaded', function () {
  const initialRole = document.body.getAttribute('data-initial-role') || 'student';
  switchRegRole(initialRole);

  // Live AJAX Student ID availability check on Student registration tab
  const stuIdInput = document.getElementById('stu-id');
  const stuIdHint = document.getElementById('stu-id-hint');
  const stuEmailInput = document.getElementById('stu-email');
  if (stuIdInput && stuIdHint) {
    stuIdInput.addEventListener('blur', async function () {
      const idVal = stuIdInput.value.trim();
      if (!/^\d{2}-\d{5}-\d$/.test(idVal)) return;
      if (stuEmailInput && !stuEmailInput.value.trim()) {
        stuEmailInput.value = idVal + '@student.aiub.edu';
      }
      try {
        const res = await fetch('../api/login/register.php?check_student_id=' + encodeURIComponent(idVal));
        const data = await res.json();
        if (data.exists) {
          stuIdHint.textContent = 'Notice: Student ID ' + idVal + ' is already registered.';
          stuIdHint.style.color = '#dc2626';
        } else {
          stuIdHint.textContent = 'Student ID ' + idVal + ' is available for registration.';
          stuIdHint.style.color = '#16a34a';
        }
      } catch (_e) {
        // Ignore live hint errors
      }
    });
  }

  // Live AJAX Linked Student lookup on Parent registration tab
  const parStuId = document.getElementById('par-student-id');
  const parStuName = document.getElementById('par-student-name');
  const parHint = document.getElementById('par-student-lookup-hint');
  if (parStuId && parStuName && parHint) {
    parStuId.addEventListener('blur', async function () {
      const idVal = parStuId.value.trim();
      if (!/^\d{2}-\d{5}-\d$/.test(idVal)) return;
      try {
        const res = await fetch('../api/login/register.php?check_student_id=' + encodeURIComponent(idVal));
        const data = await res.json();
        if (data.exists && data.student) {
          parStuName.value = data.student.full_name;
          parHint.textContent = 'Verified AIUB Student: ' + data.student.full_name + ' (' + (data.student.assigned_bus || 'Assigned') + ')';
          parHint.style.color = '#16a34a';
        } else {
          parHint.textContent = 'Student ID not yet in database; you can still pre-link this ID.';
          parHint.style.color = '#d97706';
        }
      } catch (_e) {
        // Ignore lookup error
      }
    });
  }

  // Attach AJAX JSON submit handler to all 3 registration forms
  document.querySelectorAll('.reg-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const fb = document.getElementById('reg-feedback');
      const submitBtn = form.querySelector('button[type="submit"]');
      const formData = new FormData(form);
      const payload = Object.fromEntries(formData.entries());

      submitBtn.disabled = true;
      try {
        const response = await fetch('../api/login/register.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': payload.csrf_token
          },
          body: JSON.stringify(payload)
        });
        const result = await response.json();
        if (result.success) {
          fb.className = 'feedback-banner feedback-success';
          fb.innerHTML = '';
          fb.appendChild(document.createTextNode(result.message + ' '));
          const signLink = document.createElement('a');
          signLink.href = 'login.php?role=' + encodeURIComponent(result.role || 'student');
          signLink.textContent = 'Proceed to Sign In →';
          fb.appendChild(signLink);
          form.reset();
          window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
          fb.className = 'feedback-banner feedback-error';
          fb.textContent = result.message || 'Registration could not be completed.';
          window.scrollTo({ top: 0, behavior: 'smooth' });
        }
      } catch (_err) {
        form.submit();
        return;
      }
      submitBtn.disabled = false;
    });
  });
});
