# DG Invitation (`DG.theabka`)

**DG Invitation** is a standard **Digital Invitation Platform** with a **3D Interactive Template Showcase** (Nuxt.js 3), **Laravel 12 + Sanctum REST API**, and **XAMPP MySQL** database—allowing users to join, order/manage events on `/me`, CRUD guest (invitationer) lists, and send personalized invitations **self-by-self**, while administrators **CRUD Invitation UI Templates** dynamically.

---

## Clean Project Structure

```text
DG.theabka/
├── frontend/             # Nuxt.js 3 (Vue 3 + Tailwind CSS) 3D Showcase, /me, Host & Admin UI
├── backend/              # Laravel 12 + Sanctum REST API + Migrations + PHPUnit Feature Tests
├── database/             # Standalone XAMPP MySQL 8 schema (dg_invitation.sql)
├── docs/                 # Step-by-step docs, Architecture, Manager Review, QA/QC & Role JDs
├── out/                  # 16:9 Executive Review Slide Deck (.html + .pdf)
└── .antigravity/         # 4-Role Engineering & QA/QC Automation Rules (rules.md)
```

---

## Quick Start

### 1. Frontend (Nuxt.js 3)
```powershell
cd frontend
npm install
npm run dev
# Open http://localhost:3000
```

### 2. Backend API (Laravel 12 + XAMPP MySQL)
```powershell
cd backend
composer install
php artisan migrate --seed
php artisan serve
# API available at http://127.0.0.1:8000/api/health
```

### Run with Docker (optional)
Requires Docker Desktop installed and running.
```powershell
# From the project root
docker compose up --build -d
```
- Frontend: http://localhost:3000
- API health: http://localhost:8000/api/health (MySQL is exposed on host port `3307` / container network `db:3306`)
- Logs: `docker compose logs -f backend frontend`
- Stop: `docker compose down` (keep data) or `docker compose down -v` (reset DB + dependency volumes)
- First startup runs `php artisan migrate --seed --force` automatically; demo accounts: `admin@dg.com` / `admin123`, `user@dg.com` / `user123`.
- Rebuild after dependency changes: `docker compose up --build -d`

### Production deployment (Docker + Caddy)
Full-stack production on one VM (Oracle Cloud Always Free, \$0): Nuxt + Laravel + MySQL + Caddy with automatic HTTPS.
Files you need:
- `docker-compose.prod.yml` — production services (db, backend, frontend, web)
- `Caddyfile` — reverse proxy + static `/uploads/*` and `/templates/*`
- `.env.production.example` — copy to `.env` on the server and fill in
- [`docs/DEPLOY_ORACLE_ALWAYS_FREE.md`](./docs/DEPLOY_ORACLE_ALWAYS_FREE.md) — step-by-step guide
```bash
cp .env.production.example .env
# edit .env (SITE_ADDRESS, APP_KEY, DB_PASSWORD, DB_ROOT_PASSWORD, SEED_ADMIN_*, ...)
docker compose -f docker-compose.prod.yml up -d --build
```

### Demo Accounts
- **Admin:** `admin@dg.com` / `admin123` → `/admin/templates` & `/admin/users`
- **Host / User:** `user@dg.com` / `user123` → `/me`

---

## Documentation Index

| # | Document | Description |
|---|---|---|
| 01 | [Requirements & User Flows](./docs/01-requirements-and-user-flows.md) | Vision, user roles, core features (User Join, Guest CRUD, Self-by-Self Send, Admin Template UI CRUD). |
| 02 | [System Architecture & Database](./docs/02-system-architecture-and-database.md) | Tech stack (**Nuxt.js 3 Frontend** + **Laravel 12 API** + **MySQL**), architecture diagram, SQL schema, and API map. |
| 03 | [Step-by-Step Implementation Guide](./docs/03-step-by-step-implementation-guide.md) | Hands-on engineering walkthrough from workspace setup to launch. |
| 04 | [Project Plan & Roadmap](./docs/04-project-plan-and-roadmap.md) | 6-week sprint plan, WBS, effort estimates, risk management, and v2 roadmap. |
| 05 | [Agent Worklog & Troubleshooting](./docs/05-agent-worklog-and-troubleshooting.md) | File ownership map, completed work log, and exact error-to-file troubleshooting reference. |
| 06 | [Manager Review & Improvements](./docs/06-manager-review-and-improvements.md) | UI/UX approval checklist and prioritized v1.5 / v2 roadmap. |
| 07 | [QA & QC Standard & Release Sign-Off](./docs/07-qa-qc-standard-and-signoff.md) | QA/QC JD, P0–P3 severity rules, bug report template, automated test log, and release sign-off. |
| 08 | [Multi-Role Team JDs & Automation Pack](./docs/08-team-roles-and-automation-pack.md) | 4-Role JDs (PM, FE, BE, QA/QC), `.antigravity/rules.md`, CI template (`docs/ci-qa-gate.yml`), and trigger commands. |

## Review Presentation Deck
- **Interactive HTML Slides (16:9):** [`out/DG-Invitation-Review-Deck.html`](./out/DG-Invitation-Review-Deck.html)
- **Printable / Shareable PDF:** [`out/DG-Invitation-Review-Deck.pdf`](./out/DG-Invitation-Review-Deck.pdf)
