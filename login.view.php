<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AIUB Bus Management System — Account Sign In</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="login.css" />
  <link rel="stylesheet" href="../config/common.css" />
  <script defer src="login-ajax.js"></script>
</head>
<body>

  <header class="top-navbar">
    <a href="login.php" class="brand-wordmark">AIUB Bus Management System</a>
    <div class="top-nav-action">
      <span class="btn-outline-sm" style="cursor:default;pointer-events:none;">Admin Part 2 (Fleet)</span>
      <span class="sos-badge font-mono">SOS Helpline: +880 1844-115000</span>
    </div>
  </header>

  <main class="login-workspace">
    <section class="login-card" aria-label="Account Sign In">
      <div class="panel-header">
        <div class="institution-tag">American International University–Bangladesh (AIUB)</div>
        <h1 class="panel-title">Account Sign In</h1>
        <p class="panel-subtitle">Select your user role to authenticate into the AIUB Bus Management System.</p>
      </div>

      <?php if ($error !== ''): ?>
        <div id="form-feedback" class="feedback-banner feedback-error" role="alert"><?= e($error) ?></div>
      <?php elseif ($notice !== ''): ?>
        <div id="form-feedback" class="feedback-banner feedback-success" role="status"><?= e($notice) ?></div>
      <?php else: ?>
        <div id="form-feedback" class="feedback-banner hidden" role="alert"></div>
      <?php endif; ?>

      <div class="role-selector" role="radiogroup" aria-label="Select User Role">
        <button type="button" class="role-btn <?= $role === 'student' ? 'active' : '' ?>" id="role-student" onclick="selectRole('student')">Student</button>
        <button type="button" class="role-btn <?= $role === 'parent' ? 'active' : '' ?>" id="role-parent" onclick="selectRole('parent')">Parent / Guardian</button>
        <button type="button" class="role-btn <?= $role === 'admin' ? 'active' : '' ?>" id="role-admin" onclick="selectRole('admin')">Administrator</button>
      </div>

      <div class="role-notice" id="role-notice-text"></div>

      <form class="auth-form" id="login-form" action="login.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>" />
        <input type="hidden" name="role" id="login-role" value="<?= e($role) ?>" />

        <div class="form-group">
          <label for="login-identifier" id="label-identifier" class="form-label">AIUB Student ID or Institutional Email</label>
          <input
            type="text"
            id="login-identifier"
            name="identifier"
            class="form-input font-mono"
            value="<?= e($identifier) ?>"
            placeholder="23-54334-3 or 23-54334-3@student.aiub.edu"
            required
          />
          <span class="field-hint" id="hint-identifier">Format: XX-XXXXX-X (Account must be approved by Administrator)</span>
        </div>

        <div class="form-group <?= $role === 'parent' ? '' : 'hidden' ?>" id="group-linked-student">
          <label for="linked-student-id" class="form-label">Linked Student’s AIUB ID</label>
          <input
            type="text"
            id="linked-student-id"
            name="linkedStudentId"
            class="form-input font-mono"
            value="<?= e($linkedStudentId) ?>"
            placeholder="23-54334-3"
          />
          <span class="field-hint">Connects your guardian dashboard to your child’s assigned bus and live GPS route.</span>
        </div>

        <div class="form-group <?= $role === 'admin' ? '' : 'hidden' ?>" id="group-admin-pin">
          <label for="admin-pin" class="form-label">Transport Control Security PIN (4 Digits)</label>
          <input
            type="password"
            id="admin-pin"
            name="adminPin"
            maxlength="4"
            class="form-input font-mono"
            placeholder="Enter 4-digit dispatch PIN"
          />
        </div>

        <div class="form-group">
          <div class="label-row">
            <label for="login-password" class="form-label">Password</label>
            <button type="button" class="forgot-link" onclick="showResetNote()">Forgot password?</button>
          </div>
          <div class="password-wrapper">
            <input
              type="password"
              id="login-password"
              name="password"
              class="form-input"
              placeholder="Enter your account password"
              required
            />
            <button type="button" class="password-toggle-btn" id="btn-toggle-pw" onclick="togglePasswordVisibility()">Show</button>
          </div>
        </div>

        <div class="form-row-inline">
          <label class="checkbox-label">
            <input type="checkbox" name="remember" value="1" checked />
            <span>Keep me signed in on this device</span>
          </label>
          <span class="forgot-link" id="link-need-account" style="cursor:default;">Module Owner: Md. Shahriar Kabir Seium (23-55092-3)</span>
        </div>

        <button type="submit" class="btn-primary-submit" id="btn-submit-login">Sign In</button>
      </form>
    </section>
  </main>
</body>
</html>
