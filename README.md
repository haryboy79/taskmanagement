# Task Management System

A bilingual (English / Bahasa Melayu) Task Management web application built with:

- **Backend:** PHP Core (no framework, no Composer)
- **Database:** MySQL via PDO
- **Frontend:** HTML + Tailwind CSS CDN + Vanilla JavaScript
- **Target:** Shared Hosting / cPanel
- **Local Dev:** XAMPP

---

## Default Accounts

| Role  | Email                          | Password  |
|-------|-------------------------------|-----------|
| Admin | admin@taskmanagement.com      | admin123  |
| Team  | team@taskmanagement.com       | admin123  |
| Client| client@taskmanagement.com     | admin123  |

> **Security:** Change all passwords immediately after first login.

---

## Local Setup (XAMPP + localhost:8001)

### 1. Prerequisites
- XAMPP installed (Apache + MySQL)
- PHP 8.1 or higher

### 2. Clone / Download

Place the project at:
```
C:\xampp\htdocs\task-management\
```
or any folder you prefer.

### 3. Configure Apache Virtual Host

Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf` and add:

```apache
<VirtualHost *:8001>
    DocumentRoot "C:/xampp/htdocs/task-management"
    ServerName localhost
    <Directory "C:/xampp/htdocs/task-management">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Open `C:\xampp\apache\conf\httpd.conf` and add/verify:
```apache
Listen 8001
```

### 4. Import Database

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named `taskmanagement` (utf8mb4_unicode_ci) — or let the SQL do it
3. Import: `database/schema.sql`

### 5. Configure the App

Edit `config/config.php`:
```php
define('BASE_URL', 'http://localhost:8001/');
define('DB_HOST',  'localhost');
define('DB_NAME',  'taskmanagement');
define('DB_USER',  'root');
define('DB_PASS',  '');
```

### 6. Enable mod_rewrite

In `C:\xampp\apache\conf\httpd.conf`, ensure:
```apache
LoadModule rewrite_module modules/mod_rewrite.so
```
and `AllowOverride All` is set for the vhost directory.

### 7. Start & Test

1. Restart Apache in XAMPP Control Panel
2. Visit: **http://localhost:8001**
3. Login with: `admin@taskmanagement.com` / `admin123`

---

## Production Deployment (Shared Hosting)

### Manual First-Time Setup

1. **Upload all files** via FTP to your hosting root (e.g. `public_html/`)
2. **Import database:** Upload `database/schema.sql` via cPanel phpMyAdmin
3. **Edit config on server:** Manually update `config/config.php` with:
   ```php
   define('APP_ENV',  'production');
   define('BASE_URL', 'https://yourdomain.com/');
   define('DB_HOST',  'localhost');
   define('DB_NAME',  'your_db_name');
   define('DB_USER',  'your_db_user');
   define('DB_PASS',  'your_db_password');
   ```
4. **Regenerate seed passwords** (optional):
   ```bash
   php -r "echo password_hash('your_password', PASSWORD_BCRYPT);"
   ```
   Paste the output into `schema.sql` before importing.

### Auto Deploy via GitHub Actions

Every push to `main` branch automatically uploads changed files via FTP.

#### Configure GitHub Secrets

In your GitHub repository: **Settings → Secrets and variables → Actions → New repository secret**

| Secret Name    | Value                              |
|---------------|------------------------------------|
| `FTP_HOST`    | Your hosting FTP hostname          |
| `FTP_USER`    | FTP username                       |
| `FTP_PASS`    | FTP password                       |
| `FTP_PROTOCOL`| `ftps`                             |
| `FTP_DIR`     | `/` or `/public_html/`             |

> `config/config.php` is **never overwritten** by the deploy workflow. It is always preserved on the server.

---

## File Structure

```
/
├── index.php              # Front controller
├── .htaccess              # URL rewriting + security
│
├── config/
│   └── config.php         # DB credentials + app settings (excluded from deploy)
│
├── core/
│   ├── Database.php       # PDO singleton
│   ├── Model.php          # Base model
│   ├── Controller.php     # Base controller (CSRF, flash, render)
│   ├── Auth.php           # Session auth helper
│   └── Router.php         # URL dispatcher
│
├── app/
│   ├── controllers/       # AuthController, DashboardController, ProfileController
│   ├── models/            # User, Task
│   └── views/
│       ├── layouts/       # main.php, auth.php
│       ├── components/    # navbar, footer, alert
│       ├── auth/          # login, register
│       ├── dashboard/
│       └── profile/
│
├── lang/
│   ├── en.php             # English translations + __() helper
│   └── ms.php             # Bahasa Melayu translations
│
├── database/
│   └── schema.sql         # Full schema + seed data
│
├── public/assets/
│   ├── css/app.css        # Custom styles
│   └── js/app.js          # Dark mode, menus, password toggle
│
├── uploads/               # User uploads (excluded from deploy)
│
└── .github/workflows/
    └── deploy.yml         # GitHub Actions FTP deploy
```

---

## Features

- **Authentication:** Login, Register (with role selection), Logout
- **Roles:** `admin` (all tasks), `team` (own tasks), `client` (own tasks)
- **Dashboard:** Welcome message, 3 stat cards (Total / Completed / Pending), Recent Activity table
- **My Profile:** Update name & WhatsApp, Change password, Language switcher, Dark mode toggle
- **Bilingual:** English ↔ Bahasa Melayu (server-side via session)
- **Dark Mode:** localStorage persistence, no flash on page load
- **Responsive:** Mobile / Tablet / Desktop
- **Security:** PDO prepared statements, CSRF tokens, XSS escaping, session fixation protection, directory access denial

---

## Security Notes

- All form submissions validated server-side
- CSRF tokens on every POST form — `hash_equals()` comparison
- `htmlspecialchars()` on all user output
- Sensitive directories denied via `.htaccess` (`/app/`, `/core/`, `/config/`, `/lang/`, `/database/`)
- `password_hash(PASSWORD_BCRYPT)` for passwords

---

## Contact

- **WhatsApp:** [+601154272790](https://wa.me/601154272790)
- **Email:** sifuimmarketing@gmail.com
