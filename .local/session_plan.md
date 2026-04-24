# Objective
Add a PHP (OOP) + MySQL admin panel and JSON API alongside the existing React/Three.js
portfolio site. Keep the React frontend untouched as the public site (port 5000) and serve
PHP on a separate port. Seed initial data with Anik Sen's portfolio info.

# Tasks

### T001: Install PHP and MariaDB system packages
- **Blocked By**: []
- **Acceptance**: `php -v` and `mysqld --version` work in the shell.

### T002: Initialize and start MariaDB server, create database + user
- **Blocked By**: [T001]
- **Acceptance**: `mysql` connects, `portfolio` DB exists, schema imported.

### T003: Build PHP project skeleton (folders, config, autoloader, router)
- **Blocked By**: [T001]
- Files: `backend/public/index.php`, `backend/classes/*`, `backend/config/*`,
  `backend/.htaccess`, `backend/includes/*`.
- **Acceptance**: `php -S` serves index.php through the front controller.

### T004: Build OOP core: Database (PDO), Router, Controller, Auth, CSRF, Validator, Uploader
- **Blocked By**: [T003]
- **Acceptance**: Classes load via autoloader, no syntax errors.

### T005: Build admin panel UI (login, dashboard, CRUD pages for hero, projects, skills, education, profile, social, SEO)
- **Blocked By**: [T002, T004]
- **Acceptance**: Admin can log in, perform CRUD on every entity, upload images
  with alt text.

### T006: Build public JSON API (read endpoints for hero, projects, skills, education, profile, social, seo)
- **Blocked By**: [T004]
- **Acceptance**: GET endpoints return JSON with CORS headers so React can fetch.

### T007: Configure PHP workflow on port 8000 (console)
- **Blocked By**: [T003]
- **Acceptance**: PHP server starts and is reachable.

### T008: Seed Anik Sen's portfolio data, create initial admin user
- **Blocked By**: [T002, T004]
- **Acceptance**: Database has the seed data; default admin login works.

### T009: Wire one example React page to consume API (proof of integration), update replit.md
- **Blocked By**: [T005, T006]
- **Acceptance**: React frontend successfully loads dynamic content from the PHP API.
