<?php
/**
 * Group 3 (Section M) — AIUB Bus Management System
 * Individual Member Module Launcher for Live VIVA Demonstration
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AIUB BMS — Group 3 (Section M) Individual Member Modules</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --navy: #003865;
      --navy-dark: #002342;
      --gold: #f5a623;
      --bg: #f4f6f9;
      --card: #ffffff;
      --text: #1e293b;
      --muted: #64748b;
      --border: #e2e8f0;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
    }
    .topbar {
      background: var(--navy);
      color: #fff;
      padding: 18px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      border-bottom: 4px solid var(--gold);
    }
    .brand { display: flex; align-items: center; gap: 14px; }
    .brand-icon {
      width: 44px; height: 44px; border-radius: 10px;
      background: var(--gold); color: var(--navy-dark);
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
    }
    .brand h1 { font-size: 20px; font-weight: 800; letter-spacing: 0.2px; }
    .brand span { font-size: 12px; color: rgba(255,255,255,0.8); display: block; }
    .top-links { display: flex; gap: 10px; flex-wrap: wrap; }
    .top-btn {
      color: #fff; text-decoration: none; font-size: 13px; font-weight: 600;
      padding: 8px 14px; border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.35);
      transition: background 0.18s;
    }
    .top-btn:hover { background: rgba(255,255,255,0.14); }
    .container { max-width: 1200px; margin: 32px auto; padding: 0 20px 48px; }
    .intro { text-align: center; margin-bottom: 28px; }
    .intro h2 { font-size: 26px; font-weight: 800; color: var(--navy); }
    .intro p { color: var(--muted); font-size: 14px; margin-top: 8px; max-width: 780px; margin-left: auto; margin-right: auto; line-height: 1.6; }
    .grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 22px;
    }
    @media (max-width: 860px) { .grid { grid-template-columns: 1fr; } }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 4px 16px rgba(0, 56, 101, 0.06);
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .badge {
      display: inline-block;
      font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px;
      padding: 4px 10px; border-radius: 999px;
      background: #e1f3fe; color: var(--navy);
    }
    .badge.leader { background: #fef3c7; color: #92400e; }
    .member-name { font-size: 19px; font-weight: 800; color: var(--navy); margin-top: 6px; }
    .member-id { font-family: 'JetBrains Mono', monospace; font-size: 13px; color: var(--muted); }
    .scope { font-size: 14px; font-weight: 700; color: var(--text); }
    .pages-list {
      list-style: none;
      display: flex; flex-wrap: wrap; gap: 6px;
    }
    .pages-list li {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px;
      background: #f1f5f9; color: #334155;
      padding: 4px 8px; border-radius: 6px;
      border: 1px solid #e2e8f0;
    }
    .folder-path {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11.5px; color: var(--muted);
      background: #f8fafc; padding: 8px 10px; border-radius: 8px;
      border: 1px dashed #cbd5e1;
      word-break: break-all;
    }
    .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: auto; padding-top: 4px; }
    .btn-primary {
      flex: 1; text-align: center; text-decoration: none;
      background: var(--navy); color: #fff;
      font-size: 13.5px; font-weight: 700;
      padding: 11px 16px; border-radius: 8px;
      transition: background 0.18s;
    }
    .btn-primary:hover { background: var(--navy-dark); }
    .btn-outline {
      flex: 1; text-align: center; text-decoration: none;
      background: #fff; color: var(--navy);
      border: 1.5px solid var(--navy);
      font-size: 13.5px; font-weight: 700;
      padding: 10px 14px; border-radius: 8px;
      transition: all 0.18s;
    }
    .btn-outline:hover { background: var(--navy); color: #fff; }
    .creds-box {
      margin-top: 28px;
      background: #fff;
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 22px 24px;
      box-shadow: 0 4px 16px rgba(0, 56, 101, 0.05);
    }
    .creds-box h3 { font-size: 16px; font-weight: 800; color: var(--navy); margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { text-align: left; padding: 9px 12px; border-bottom: 1px solid #e2e8f0; }
    th { background: #f8fafc; color: var(--navy); font-weight: 700; }
    code { font-family: 'JetBrains Mono', monospace; background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 12px; }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <div class="brand-icon"><i class="fa-solid fa-bus"></i></div>
      <div>
        <h1>AIUB Bus Management System — Group 3 (Section M)</h1>
        <span>CSC 3215 Web Technologies · Strictly Separated 4-Member Folders (Centralized Auth &amp; DB in Member 01)</span>
      </div>
    </div>
    <div class="top-links">
      <a class="top-btn" href="01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/database/er-diagram.png" target="_blank"><i class="fa-solid fa-diagram-project"></i> View ER Diagram (PNG)</a>
      <a class="top-btn" href="01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/database/er-diagram.html" target="_blank"><i class="fa-solid fa-table"></i> Interactive Schema</a>
    </div>
  </header>

  <main class="container">
    <section class="intro">
      <h2>4 Individual Member Folders — Live Demo Launcher</h2>
      <p>
        Each teammate's folder contains <strong>strictly their own files only</strong> (zero duplicated login, config, or database files in other folders).
        All Login, Registration, Logout, Config, and MySQL Database files live exclusively in Member 01's folder, and all 4 folders connect together seamlessly on the live <code>aiub_bms</code> database.
      </p>
    </section>

    <section class="grid">
      <!-- Member 1 -->
      <article class="card">
        <div class="card-top">
          <div>
            <span class="badge leader">Member 01 · Group Leader</span>
            <h3 class="member-name">Md. Tahmidur Rahman Khan</h3>
            <div class="member-id">AIUB ID: 23-54334-3</div>
          </div>
          <i class="fa-solid fa-shield-halved" style="font-size:28px;color:#003865;"></i>
        </div>
        <div class="scope">Login, Registration, Logout, Core Config/DB &amp; Admin Dashboard Part 1 (50%)</div>
        <ul class="pages-list">
          <li>login.php</li>
          <li>register.php</li>
          <li>logout.php</li>
          <li>admin/index.php</li>
          <li>pending-passes.php</li>
          <li>students-parents.php</li>
          <li>notifications-reports.php</li>
          <li>feedback-sos.php</li>
        </ul>
        <div class="folder-path">Folder: 01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/</div>
        <div class="actions">
          <a class="btn-primary" href="01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/login/login.php" target="_blank"><i class="fa-solid fa-right-to-bracket"></i> Open Login / Register</a>
          <a class="btn-outline" href="01_Tahmidur_Rahman_Khan_23-54334-3_Login_And_Admin_Part1/admin/index.php" target="_blank"><i class="fa-solid fa-gauge-high"></i> Open Admin Part 1</a>
        </div>
      </article>

      <!-- Member 2 -->
      <article class="card">
        <div class="card-top">
          <div>
            <span class="badge">Member 02 · Group Member</span>
            <h3 class="member-name">Md. Shahriar Kabir Seium</h3>
            <div class="member-id">AIUB ID: 23-55092-3</div>
          </div>
          <i class="fa-solid fa-bus-simple" style="font-size:28px;color:#003865;"></i>
        </div>
        <div class="scope">Admin Dashboard Part 2 — Fleet, Drivers, Routes &amp; Scheduling (50%)</div>
        <ul class="pages-list">
          <li>admin/index.php (Fleet)</li>
          <li>buses.php</li>
          <li>drivers.php</li>
          <li>routes.php</li>
          <li>pickup-points.php</li>
          <li>schedules.php</li>
        </ul>
        <div class="folder-path">Folder: 02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/</div>
        <div class="actions">
          <a class="btn-primary" href="02_Shahriar_Kabir_Seium_23-55092-3_Admin_Part2_Fleet/admin/index.php" target="_blank"><i class="fa-solid fa-route"></i> Open Admin Part 2 (Fleet)</a>
        </div>
      </article>

      <!-- Member 3 -->
      <article class="card">
        <div class="card-top">
          <div>
            <span class="badge">Member 03 · Group Member</span>
            <h3 class="member-name">Arnob Saha</h3>
            <div class="member-id">AIUB ID: 23-54613-3</div>
          </div>
          <i class="fa-solid fa-user-graduate" style="font-size:28px;color:#003865;"></i>
        </div>
        <div class="scope">Student Dashboard (100% — All 9 Pages)</div>
        <ul class="pages-list">
          <li>index.php</li>
          <li>my-pass.php</li>
          <li>buy-pass.php</li>
          <li>schedules.php</li>
          <li>bookings.php</li>
          <li>live-tracking.php</li>
          <li>notifications.php</li>
          <li>feedback-sos.php</li>
          <li>profile.php</li>
        </ul>
        <div class="folder-path">Folder: 03_Arnob_Saha_23-54613-3_Student_Dashboard/</div>
        <div class="actions">
          <a class="btn-primary" href="03_Arnob_Saha_23-54613-3_Student_Dashboard/student/index.php" target="_blank"><i class="fa-solid fa-graduation-cap"></i> Open Student Dashboard</a>
        </div>
      </article>

      <!-- Member 4 -->
      <article class="card">
        <div class="card-top">
          <div>
            <span class="badge">Member 04 · Group Member</span>
            <h3 class="member-name">Aritra Mallick Joy</h3>
            <div class="member-id">AIUB ID: 23-54310-3</div>
          </div>
          <i class="fa-solid fa-people-roof" style="font-size:28px;color:#003865;"></i>
        </div>
        <div class="scope">Parent / Guardian Dashboard (100% — All 8 Pages)</div>
        <ul class="pages-list">
          <li>index.php</li>
          <li>layout.php</li>
          <li>student-profile.php</li>
          <li>assigned-bus.php</li>
          <li>pickup-schedule.php</li>
          <li>travel-status.php</li>
          <li>notifications.php</li>
          <li>transport-office.php</li>
        </ul>
        <div class="folder-path">Folder: 04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/</div>
        <div class="actions">
          <a class="btn-primary" href="04_Aritra_Mallick_Joy_23-54310-3_Parent_Dashboard/parent/index.php" target="_blank"><i class="fa-solid fa-user-shield"></i> Open Parent Dashboard</a>
        </div>
      </article>
    </section>

    <section class="creds-box">
      <h3><i class="fa-solid fa-key"></i> Pre-Seeded Demo Accounts (Auto-Initialized in MySQL <code>aiub_bms</code>)</h3>
      <table>
        <thead>
          <tr>
            <th>Role</th>
            <th>Login Identifier</th>
            <th>Extra Verification</th>
            <th>Password</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Administrator</strong> (Folders 01 &amp; 02)</td>
            <td><code>admin.transport@aiub.edu</code> (or <code>admin</code>)</td>
            <td>4-Digit PIN: <code>4303</code> (Reg Auth Code: <code>AIUB-TRN-2026</code>)</td>
            <td><code>admin1234</code></td>
          </tr>
          <tr>
            <td><strong>Student</strong> (Folder 03)</td>
            <td><code>23-54613-3</code> (Arnob) · <code>23-54334-3</code> · <code>23-54310-3</code></td>
            <td>Approved student accounts</td>
            <td><code>student123</code></td>
          </tr>
          <tr>
            <td><strong>Parent / Guardian</strong> (Folder 04)</td>
            <td><code>01914-552019</code> (or <code>01711-234567</code>, <code>01817-998812</code>)</td>
            <td>Linked Student ID: <code>23-54310-3</code> (or <code>23-54334-3</code>, <code>23-54613-3</code>)</td>
            <td><code>parent123</code></td>
          </tr>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
