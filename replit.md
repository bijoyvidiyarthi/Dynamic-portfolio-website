# Anik Sen Portfolio (Hybrid)

## Overview
Personal portfolio that combines a React/Three.js public site with a PHP (OOP)
admin panel and JSON API backed by MariaDB. The React frontend remains the
sole public-facing site; PHP serves the admin UI at `/admin` and a public
read-only JSON API at `/api/*`. React fetches dynamic content from the PHP API
through Vite's dev-server proxy.

## Architecture
- **Frontend (port 5000)** — React 18 + Vite + Three.js (existing site, untouched)
  - `vite.config.ts` proxies `/api` and `/uploads` to `http://127.0.0.1:8000`
  - `src/api/portfolioApi.ts` — typed fetch helper used by components
  - `src/components/Career.tsx` — example component hydrated from `/api/education`
    with the original hard-coded data as fallback
- **Backend (port 8000)** — PHP 8.4 OOP, custom MVC, PDO/MariaDB
  - `backend/public/index.php` — front controller + middleware stack + route table
  - `backend/public/router.php` — built-in dev-server router (serves `/uploads`)
  - `backend/public/.htaccess` — Apache rewrite for production
  - `backend/classes/` — Database, Router, Controller, Auth, Csrf, Session,
    Request, Response, Validator, Uploader, View, Autoloader
  - `backend/controllers/` — AuthController, AdminController + one per entity,
    ApiController for the JSON endpoints
  - `backend/models/` — Admin, Profile, Hero, Project, Skill, Education,
    SocialLink, SeoSetting
  - `backend/views/admin/*` — server-rendered admin UI (login, dashboard, CRUD)
  - `backend/config/` — `config.php`, `schema.sql`, `seed.sql`
  - `backend/scripts/seed.php` — applies schema and seeds Anik Sen's content
- **Database** — MariaDB on port 3000, datadir `.data/mysql`, socket
  `.data/mysql.sock`, database `portfolio`

## Tech Stack
- **Frontend**: Vite 5, React 18, TypeScript, three / @react-three/{fiber,drei,rapier,cannon,postprocessing}, gsap, react-fast-marquee
- **Backend**: PHP 8.4, PDO (MariaDB), custom OOP framework (no Composer deps)
- **Database**: MariaDB 10.x

## Project Structure
- `src/` — React app
- `public/` — static frontend assets (3D models, draco decoder)
- `backend/` — PHP admin + API
- `backend/public/uploads/` — image uploads written by admin (served by both PHP and Vite proxy)
- `index.html`, `vite.config.ts`, `tsconfig*.json`, `eslint.config.js`

## Workflows
- `Start application` — `npm run dev` on port 5000 (webview)
- `PHP Backend` — `php -S 0.0.0.0:8000 -t backend/public backend/public/router.php` on port 8000 (console)
- `MariaDB` — `mysqld --datadir=.data/mysql --port=3000 --bind-address=0.0.0.0 --socket=.data/mysql.sock --skip-grant-tables` on port 3000 (console)

## API Endpoints (read-only, CORS-enabled)
- `GET /api/profile`, `/api/hero`, `/api/projects`, `/api/projects/{slug}`,
  `/api/skills`, `/api/education`, `/api/social`, `/api/seo`, `/api/summary`

## Admin
- URL: `http://localhost:8000/admin/login` (or `/admin/login` proxied if you
  add it to `vite.config.ts`)
- Default credentials: **`admin`** / **`ChangeMe123!`** — change immediately
  via the admin UI after first login.
- Features: session-based auth (`password_hash` + `password_verify`), CSRF on
  every mutation, image upload with alt text, CRUD for hero, profile,
  projects, skills, education, social links, and SEO settings.

## Key Schema Notes
- `skills.proficiency` (0–100), not `level`
- `education.year_start` / `year_end` / `field_of_study` / `grade`
- `social_links.is_active` + `label`
- `seo_settings.page_key` / `meta_title` / `meta_description` / `meta_keywords` / `og_image` / `canonical_url`
- `projects.video_url` / `external_url` / `client` (no `tech_stack` / `repo_url`)

## Deployment
- React frontend deploys as `static` (`npm run build` → `dist`).
- The PHP backend + MariaDB are intended for a separate host (any
  Apache/Nginx + PHP 8 + MariaDB environment); the `.htaccess` in
  `backend/public` already routes everything through `index.php`.

## Recent Changes
- 2026-04-24: Added PHP/MariaDB hybrid backend. Built OOP core (Database,
  Router, Auth, Csrf, Validator, Uploader, View), full admin panel with CRUD
  for every content type, public JSON API with CORS, schema + seed for Anik
  Sen's portfolio, and a Vite proxy so React can call `/api/*` and `/uploads`.
  Wired `Career.tsx` to `/api/education` as the proof-of-integration example.
- 2026-04-24: Initial Replit import setup. Configured Vite for 0.0.0.0:5000
  with `allowedHosts: true`; added a TypeScript module declaration for
  `gsap-trial/SplitText` and tightened a couple of non-null assertions in
  `splitText.ts` so `tsc -b` passes during build.
