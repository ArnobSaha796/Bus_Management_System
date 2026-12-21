/**
 * AJAX & UI Script for login.php (login-ajax.js)
 * Submits credentials asynchronously via JSON API (../api/login/login.php)
 * while preserving full standard PHP POST fallback.
 */

const ROLE_UI = {
  student: {
    label: 'AIUB Student ID or Institutional Email',
    placeholder: '23-54334-3 or 23-54334-3@student.aiub.edu',
    hint: 'Format: XX-XXXXX-X (Account must be approved by Administrator)',
    notice: '<strong>Student Access:</strong> Primary campus commuter portal. Purchase monthly bus passes, reserve seats, select pickup points, track buses live, and access SOS alerts.',
    submit: 'Sign In as Student'
  },
  parent: {
    label: 'Registered Guardian Phone or Email',
    placeholder: '01711-234567 or habibur.guardian@example.com',
    hint: 'Linked to an approved AIUB Student ID for journey monitoring',
    notice: '<strong>Parent / Guardian Access:</strong> View your linked student’s assigned bus, driver profile, pickup schedule, and live travel status.',
    submit: 'Sign In as Parent / Guardian'
  },
  admin: {
    label: 'Administrator Username or Staff Email',
    placeholder: 'admin.transport@aiub.edu',
    hint: 'Restricted to AIUB Office of Transport & Operations',
    notice: '<strong>Administrator Access:</strong> Approve student registrations, manage buses, drivers, routes, schedules, verify pass payments, and handle complaints.',
    submit: 'Sign In as Administrator'
  }
};

function selectRole(role) {
  const cfg = ROLE_UI[role] || ROLE_UI.student;
  document.getElementById('login-role').value = role;
  ['student', 'parent', 'admin'].forEach(function (r) {
    document.getElementById('role-' + r).classList.toggle('active', r === role);
  });
  document.getElementById('label-identifier').textContent = cfg.label;
  document.getElementById('login-identifier').placeholder = cfg.placeholder;
  document.getElementById('hint-identifier').textContent = cfg.hint;
  document.getElementById('role-notice-text').innerHTML = cfg.notice;
  document.getElementById('btn-submit-login').textContent = cfg.submit;
  document.getElementById('group-linked-student').classList.toggle('hidden', role !== 'parent');
  document.getElementById('group-admin-pin').classList.toggle('hidden', role !== 'admin');
  document.getElementById('linked-student-id').required = (role === 'parent');
  document.getElementById('admin-pin').required = (role === 'admin');
  const needAccountEl = document.getElementById('link-need-account');
  if (needAccountEl && needAccountEl.tagName === 'A') {
    needAccountEl.href = 'register.php?role=' + role;
  }
}

function togglePasswordVisibility() {
  const input = document.getElementById('login-password');
  const btn = document.getElementById('btn-toggle-pw');
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  btn.textContent = show ? 'Hide' : 'Show';
}

function showResetNote() {
  const fb = document.getElementById('form-feedback');
  fb.className = 'feedback-banner feedback-warning';
  fb.textContent = 'Please contact AIUB Transport Office (+880 1844-115000) or transport@aiub.edu to reset your account credentials.';
}

document.addEventListener('DOMContentLoaded', function () {
  const roleInput = document.getElementById('login-role');
  if (roleInput) {
    selectRole(roleInput.value);
  }

  const form = document.getElementById('login-form');
  if (!form) return;

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const fb = document.getElementById('form-feedback');
    const submitBtn = document.getElementById('btn-submit-login');
    const formData = new FormData(form);
    const payload = {
      csrf_token: formData.get('csrf_token'),
      role: formData.get('role'),
      identifier: formData.get('identifier'),
      linkedStudentId: formData.get('linkedStudentId'),
      adminPin: formData.get('adminPin'),
      password: formData.get('password'),
      remember: formData.get('remember') ? 1 : 0
    };

    submitBtn.disabled = true;
    try {
      const response = await fetch('../api/login/login.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': payload.csrf_token
        },
        body: JSON.stringify(payload)
      });
      const result = await response.json();
      if (result.success && result.redirect) {
        fb.className = 'feedback-banner feedback-success';
        fb.textContent = result.message + ' Redirecting...';
        window.location.href = result.redirect;
      } else {
        fb.className = 'feedback-banner feedback-error';
        fb.textContent = result.message || 'Sign in failed. Please check your credentials.';
        submitBtn.disabled = false;
      }
    } catch (_err) {
      // Fallback to standard PHP POST if network/fetch fails
      form.submit();
    }
  });
});
