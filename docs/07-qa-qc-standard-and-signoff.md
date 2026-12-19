# 07. QA & QC Standard, Job Description & Release Sign-Off — DG Invitation

---

## 1. Job Description (JD): QA & QC Engineer / Web App Quality Lead

**Role Title:** QA & QC Engineer (Web Applications)  
**Focus:** Process quality (QA), release verification (QC), automation, and bug triage.

### Core Responsibilities
- **Quality Assurance (Process):** Define and enforce coding standards, Git branching/PR review rules, environment parity (dev/staging/prod), and CI/CD quality gates.
- **Quality Control (Testing):** Design and execute manual and automated test plans across functional flows, edge cases, responsive viewports, browsers, and APIs before every release.
- **Bug Management:** Log reproducible defects with clear severity (`P0–P3`), steps to reproduce, expected vs. actual results, screenshots/videos, and environment details; verify fixes via regression testing.
- **Security & Performance Baseline:** Check server-side auth/role enforcement, input validation, CORS/HTTPS hygiene, page load times, and API latency.
- **Release Sign-Off:** Own the staging-to-production go/no-go checklist and maintain test documentation and runbooks.

### Required Qualifications
- Experience testing modern web apps (SPAs/SSR, REST/GraphQL APIs, relational/NoSQL databases).
- Proficiency with browser DevTools, API testing tools (Postman/Insomnia/curl), and Git workflows.
- Hands-on experience with at least one automated testing framework (e.g., Playwright, Cypress, or Jest/Vitest).
- Clear technical writing skills for test cases, bug reports, and release notes.

---

## 2. QA vs. QC Framework & Bug Severity Rules

| Area | QA (Prevention / Process) | QC (Detection / Verification) |
|---|---|---|
| **Goal** | Prevent bugs from being introduced | Catch bugs before users see them |
| **Owner** | Developers + Tech Lead | QA/QC Engineer + Product Owner |
| **When** | During planning, coding, and PR review | On staging builds before release |
| **Outputs** | Standards, linters, unit/API tests, CI checks | Test runs, bug reports, sign-off checklist |

### Bug Severity Definitions (Acceptance Bar)
- **P0 (Blocker):** App crash, data loss, broken login/payment, exposed secret, or security bypass. **Must be `0` to release.**
- **P1 (Critical):** Core user flow broken with no workaround (e.g., cannot submit form/order, wrong calculation). **Must be `0` to release.**
- **P2 (Major):** Feature partially broken or awkward workaround exists (e.g., filter bug, layout overlap on mobile). **Fix before release or explicitly defer.**
- **P3 (Minor):** Cosmetic typo, minor spacing, low-impact UI polish. **Log for backlog.**

---

## 3. Standard Developer Bug Report Template

```markdown
**Title:** [Area] Short description of issue
**Severity:** P0 / P1 / P2 / P3
**Environment:** Staging / Prod | URL/Route: `/...`
**Browser / OS / Device:** e.g., Chrome 131 / Windows 11 / 1440×900

**Steps to Reproduce:**
1. ...
2. ...
3. ...

**Expected Result:** ...
**Actual Result:** ...
**Evidence:** [Screenshot / Screen Recording / Console or Network log]
```

---

## 4. Executed QA & QC Test Run — DG Invitation (`v2.0`)

**Environment:** Local Staging (`http://localhost:3000`) | Nuxt 3.21.11 / Nitro 2.14.0 | XAMPP MySQL (`127.0.0.1:3306 / dg_invitation`)  
**Release Verdict:** **GO — APPROVED FOR STAGING/DEMO RELEASE** (`P0: 0`, `P1: 0`, `P2: 0`, `P3: 0 open`)

### Automated API, RBAC, Validation & MySQL QC Results (`18 / 18 PASSED`)

| Test Case ID | Category | Result | Evidence |
|---|---|---|---|
| `SEC-UNAUTH /api/admin/stats` | Security | **PASS** | `HTTP 401` |
| `SEC-UNAUTH /api/admin/users` | Security | **PASS** | `HTTP 401` |
| `SEC-UNAUTH /api/admin/db-status` | Security | **PASS** | `HTTP 401` |
| `SEC-UNAUTH /api/events` | Security | **PASS** | `HTTP 401` |
| `SEC-UNAUTH POST /api/templates` | Security | **PASS** | `HTTP 401` |
| `AUTH-INVALID-LOGIN` | Auth | **PASS** | `HTTP 401` |
| `AUTH-HOST-LOGIN` | Auth | **PASS** | `HTTP 200` (`role: user`) |
| `SEC-RBAC-HOST-ADMIN-STATS` | RBAC / IDOR | **PASS** | `HTTP 403` |
| `SEC-RBAC-HOST-CREATE-TPL` | RBAC / IDOR | **PASS** | `HTTP 403` |
| `AUTH-ADMIN-LOGIN` | Auth | **PASS** | `HTTP 200` (`role: admin`) |
| `ADMIN-STATS-KPI` | Functional | **PASS** | `2 users, 1 event, 4 guests, 4 templates, 1 RSVP` |
| `MYSQL-LIVE-CONNECTED` | Database | **PASS** | `connected: true` (`dg_invitation`, all 5 tables synced) |
| `PUBLIC-TEMPLATES-LIST` | Functional | **PASS** | `4 active templates` (incl. `Royal Burgundy Luxury Suite`) |
| `PUBLIC-INVITE-PERSONALIZED` | Functional | **PASS** | `HTTP 200` (`sokhdara01` matched) |
| `VAL-RSVP-MISSING-TOKEN` | Validation | **PASS** | `HTTP 400` |
| `VAL-CHECKIN-EMPTY-TOKEN` | Validation | **PASS** | `HTTP 400` |
| `VAL-BULK-EMPTY-ARRAY` | Validation | **PASS** | `HTTP 400` |
| `SEC-ADMIN-NO-SELF-DELETE` | Security | **PASS** | `HTTP 400` |

### Defects Found & Resolved During QA/QC Pass

| Bug ID | Severity | Issue | Fix Applied & Verified |
|---|---|---|---|
| `BUG-001` | **P2** | `GET /api/templates?all=1` exposed draft templates without checking Admin role | Restricted `?all=1` to `sessionUser?.role === 'admin'` in `server/api/templates/index.get.ts` |
| `BUG-002` | **P2** | `db.json` overwrote XAMPP MySQL on restart instead of loading from MySQL first | Added `loadSnapshotFromMySql()` in `server/utils/mysql.ts` & `server/plugins/mysql-init.ts` |
| `BUG-003` | **P2** | `/dashboard/events/[id]/checkin` threw raw `401` when logged out | Added `useAuth()` guard + Sign-In prompt in `pages/dashboard/events/[id]/checkin.vue` |
| `BUG-004` | **P3** | Navigating from `/me` to `/admin/templates` kept the `/me` browser tab title | Added explicit `useHead({ title })` across `admin/templates.vue`, `admin/users.vue`, `checkin.vue`, `login.vue`, `register.vue` |
| `BUG-005` | **QA** | Missing root `.gitignore` for `.env` and `server/data/db.json` | Created `.gitignore` protecting secrets, local DB cache, and build outputs |

---

## 5. Full-Stack QA & QC Sign-Off Checklist

- [x] **QA: Code & Process:** `.env.example` & `.gitignore` configured (no committed secrets), `npm run build` exits `0` with zero errors, zero browser console errors.
- [x] **QC: Functionality & UX:** Auth, 3D Home Template Showcase + Live Preview, User `/me` Order History & Profile CRUD, Guest CRUD + Bulk CSV Import/Export + Self-by-Self Send, Admin Template Studio + Users/MySQL dashboard, Event-Day Check-In, and Public Personalized Invitation + RSVP all verified.
- [x] **QC: Responsive & Browser:** Mobile hamburger drawer verified (`layouts/default.vue`), 390px mobile preview cards verified, Khmer UTF-8 typography (`Noto Sans Khmer` / `Noto Serif Khmer`, `line-height: 1.55`) verified.
- [x] **QC: Security & Performance:** Server-side RBAC (`401`/`403`), HMAC `timingSafeEqual` session cookies, input validation (`400`), safe soft-delete on templates in use, and live XAMPP MySQL sync verified.
- [ ] **Production Go-Live Prerequisites (Before Public Internet Deploy):** Enable HTTPS (`Secure` session cookie), rotate `SESSION_SECRET` & `PASSWORD_SALT` in production `.env`, remove demo credential quick-fill buttons on `login.vue`, and schedule automated daily MySQL `mysqldump` backups.
