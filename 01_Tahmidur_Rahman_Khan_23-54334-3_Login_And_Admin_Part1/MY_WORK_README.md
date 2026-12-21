# Individual Module — Md. Tahmidur Rahman Khan (ID: 23-54334-3, Group Leader)

- **Course:** CSC 3215 Web Technologies (Fall 2026–27) — Group 3, Section M
- **Assigned Scope:** Authentication (Login, Registration, Logout), Core Database/Security/Session Architecture, and **Admin Dashboard Part 1 (50%)**.

## My Individual Pages & Files
1. **Authentication (`login/`):**
   - `login/login.php`, `login/login-ajax.js`, `models/login/LoginModel.php`, `controllers/login/LoginController.php`, `views/login/login.view.php`, `api/login/login.php`
   - `login/register.php`, `login/register-ajax.js`, `models/login/RegisterModel.php`, `controllers/login/RegisterController.php`, `views/login/register.view.php`, `api/login/register.php`
   - `login/logout.php`, `controllers/login/LogoutController.php`
2. **Core Architecture (`config/`, `database/`):**
   - `config/db.php`, `config/auth.php`, `config/security.php`, `config/validator.php`, `config/common.css`
   - `database/aiub_bms.sql`, `database/aiub_bms_er_diagram.drawio`, `database/er-diagram.png`
3. **Admin Dashboard Part 1 (5 Pages):**
   - `admin/index.php` (Admin Home — Operations & Approvals overview)
   - `admin/pending-passes.php` (Verify payments, approve/decline bus passes)
   - `admin/students-parents.php` (Approve/deactivate accounts, CRUD students & linked parents)
   - `admin/notifications-reports.php` (Broadcast announcements & live reports)
   - `admin/feedback-sos.php` (Resolve student feedback, complaints & SOS emergencies)
   - Plus each page's dedicated `models/admin/*`, `controllers/admin/*`, `views/admin/*`, `api/admin/*`, and `admin/*-ajax.js`.

## Demo Credentials (Admin)
- **Email / Username:** `admin.transport@aiub.edu` (or `admin` / `ADM-2026-03`)
- **Password:** `admin1234`
- **4-Digit Security PIN:** `4303`
- **Admin Registration Auth Code:** `AIUB-TRN-2026`
