# DG Invitation (DG.theabka) — Multi-Agent Worklog & Troubleshooting Guide

> **Document Purpose:** Living operational reference tracking multi-agent ownership, completed deliverables (MVP + v1.5), v2 backlog items, exact error-to-file troubleshooting mappings, and QC verification results for **DG Invitation** (`d:\Xammp\htdocs\DG.theabka`).
> **Last Updated:** 2026-12-19 (v1.5 & P1 Final QC Sign-Off — `npm run build` PASSED with exit code 0)

---

## Section 1: Multi-Agent Responsibilities & File Ownership Map

Each specialist agent owned a strict set of directories/files to enable conflict-free parallel delivery:

| Agent Role | Core Responsibilities | Owned Files / Directories |
| :--- | :--- | :--- |
| **Orchestrator (Parent)** | Architecture planning, task delegation, cross-agent integration, shared scaffolding, P0/P1 coordination | `docs/01-*` to `docs/04-*`, `frontend/nuxt.config.ts`, `frontend/types/invitation.ts`, `frontend/composables/useAuth.ts`, `frontend/layouts/default.vue`, `frontend/components/InvitationCardRenderer.vue`, `frontend/pages/index.vue`, `frontend/pages/login.vue`, `frontend/pages/register.vue`, `frontend/pages/admin/templates.vue` |
| **Backend Specialist** | Nitro REST API routes, hardened session auth (`timingSafeEqual`), centralized validation, admin stats, Bulk CSV Guest Import API, XAMPP MySQL 8 schema, JSON DB persistence | `database/dg_invitation.sql`, `frontend/server/utils/db.ts`, `frontend/server/utils/auth.ts`, `frontend/server/utils/validation.ts`, `frontend/server/api/admin/stats.get.ts`, `frontend/server/api/auth/*`, `frontend/server/api/templates/*`, `frontend/server/api/events/*`, `frontend/server/api/events/[id]/guests/bulk.post.ts`, `frontend/server/api/invite/*` |
| **Frontend Host & Guest Specialist** | Host Event Dashboard (Events CRUD, Visual Template Picker, Edit Event + Schedule + KHQR Digital Gift modal), Guest CRUD, Bulk CSV Import modal, UTF-8 BOM Excel-safe CSV Export, Self-by-Self Sending Workbench | `frontend/pages/dashboard/index.vue`, `frontend/pages/dashboard/events/[id]/guests.vue` |
| **Frontend Public Card Specialist** | Full-bleed public invitation layout (`blank.vue`), personalized guest invitation page (`/i/[slug]?g=[token]`), SSR `useSeoMeta`, KHQR Digital Gift (`ចងដៃ`), interactive RSVP form, live Wishes Wall, preview mode | `frontend/layouts/blank.vue`, `frontend/pages/i/[slug].vue`, `frontend/components/InvitationCardRenderer.vue` |
| **Product & Engineering Manager** | Executive product/engineering review, Team Board, UI/UX audit, prioritized v1.5 & v2 improvement roadmap | `docs/06-manager-review-and-improvements.md` |
| **QC & Documentation Specialist** | Code & UX auditing, P0/P1/v1.5 verification, Nuxt 3 production build verification, maintaining worklog, troubleshooting map, and README index | `docs/05-agent-worklog-and-troubleshooting.md`, `docs/06-manager-review-and-improvements.md`, `README.md` |

---

## Section 2: Completed Work Summary (MVP + v1.5 Sign-Off)

### 2.1 Core Scaffold, Types & Shared Frontend (Completed & v1.5-Upgraded)
- **`frontend/nuxt.config.ts`** — Nuxt 3.21.11 + `@nuxtjs/tailwindcss` + Google Fonts (`Noto Sans Khmer`, `Noto Serif Khmer`, `Playfair Display`, `Plus Jakarta Sans`).
- **`frontend/types/invitation.ts`** — Shared TypeScript interfaces upgraded with `KhqrGiftInfo` and `TemplateUiConfig.sections.khqrGift`.
- **`frontend/composables/useAuth.ts`** — SSR-safe auth composable (`useState` + SSR cookie forwarding), upgraded with `try/finally` safety in `logout()` so local session state always clears.
- **`frontend/pages/login.vue` & `frontend/pages/register.vue`** — Upgraded to auto-redirect already-authenticated users to `/dashboard` or `/admin/templates`.
- **`frontend/layouts/default.vue`** — Sticky top header with role-aware navigation, P0 mobile hamburger drawer (`< 768px`), and `exact-active-class` on `Home`.
- **`frontend/components/InvitationCardRenderer.vue`** — Upgraded with:
  - Distinct visual **`ornamentStyle`** motifs (`khmer-gold`, `minimal-line`, `floral-blush`).
  - Live **`<ClientOnly>` countdown timer** (Days / Hours / Minutes / Seconds) and deterministic date formatting (eliminating cross-timezone SSR hydration mismatches).
  - **KHQR Digital Gift (`ចងដៃ`)** section rendering host QR image & bank account info when enabled.
  - Envelope cover toggle fix (re-enabling `envelopeIntro` cleanly resets cover state in live preview).
- **`frontend/pages/admin/templates.vue`** — Upgraded with live **Platform KPI strip** from `GET /api/admin/stats`, `ornamentStyle` selector, `khqrGift` section toggle, SSR cookie forwarding in `loadTemplates()`, and `try/catch` error alert UI.

### 2.2 Backend Specialist (Completed & v1.5-Upgraded)
- **Created `database/dg_invitation.sql`** — Production-ready **XAMPP MySQL 8** (`utf8mb4_unicode_ci`) schema script covering `users`, `invitation_templates`, `events`, `guests`, and `guest_rsvps` with indexes and foreign keys.
- **Created `frontend/server/api/events/[id]/guests/bulk.post.ts`** — Bulk CSV Guest Import API with server-side validation, duplicate handling, and batch `inviteToken` generation.
- **Created `frontend/server/api/admin/stats.get.ts`** — Admin-only analytics endpoint returning platform-wide counts (users, templates, events, guests, RSVPs).
- **Created `frontend/server/utils/validation.ts`** — Centralized input validation & sanitization helpers.
- **Hardened `frontend/server/utils/auth.ts` & API Routes** — Upgraded session/credential verification using `crypto.timingSafeEqual`, strict role/ownership guards, safe template archiving, and clean error responses.

### 2.3 Frontend Host & Guest Specialist (Completed & v1.5-Upgraded)
- **`frontend/pages/dashboard/index.vue`** — Host Event Dashboard with Events CRUD, Visual Template Picker, and upgraded **Edit Event + Schedule + KHQR Digital Gift modal**.
- **`frontend/pages/dashboard/events/[id]/guests.vue`** — Guest (Invitationer) CRUD & Self-by-Self Sending Workbench upgraded with:
  - **Bulk CSV Guest Import modal** calling `POST /api/events/[id]/guests/bulk`.
  - **1-click UTF-8 BOM Excel-safe CSV Export** (preserves Khmer Unicode characters cleanly in Microsoft Excel).
  - Customizable Khmer/English greeting template, 1-click Copy / Telegram / WhatsApp / QR modal, and funnel tracking (`Not Sent → Sent → Opened → RSVP`).

### 2.4 Frontend Public Card Specialist (Completed & v1.5-Upgraded)
- **`frontend/layouts/blank.vue`** — Clean distraction-free full-viewport layout for public guest invitation cards.
- **`frontend/pages/i/[slug].vue`** — Personalized public invitation page with SSR `useSeoMeta`, envelope reveal, **`khqrGift` prop passthrough** to `InvitationCardRenderer`, interactive RSVP form (`maxPax` stepper), live Wishes Wall, and `?preview=1` mode.

### 2.5 Product & Engineering Manager (Completed)
- **`docs/06-manager-review-and-improvements.md`** — Executive review, Team Board, UI/UX approval matrix, and updated P0/P1/v1.5 completion status + v2 backlog.

### 2.6 QC & Documentation Specialist (Completed)
- Audited all shared & v1.5 deliverables, verified clean `npm run build` (Exit Code 0), finalized `docs/05-agent-worklog-and-troubleshooting.md`, marked completed P0/P1/v1.5 items in `docs/06-manager-review-and-improvements.md`, and updated `README.md`.

---

## Section 3: Pending / Next Processing Items (v2 Backlog)

All P0 blockers, P1 polish items, and core v1.5 features (**KHQR Digital Gift `ចងដៃ`**, **Bulk CSV Import/Export**, **XAMPP MySQL 8 schema**, **Admin KPI strip**, **Live Countdown & Ornament Motifs**) are **DONE**.

Remaining **v2 Backlog** items tracked in [`docs/06-manager-review-and-improvements.md`](./06-manager-review-and-improvements.md):
1. **Live MySQL Adapter** — Connect Nitro server utils to XAMPP MySQL 8 (`database/dg_invitation.sql`) via Prisma/Drizzle + `scrypt`/`argon2id` password hashing + `Secure` cookies + API rate limiting.
2. **Cloudflare R2 / AWS S3 Media Uploads** — Direct image upload for KHQR codes, template backgrounds, and pre-wedding photo gallery carousels.
3. **Background Wedding Music Toggle** — Ambient instrumental track triggered on "Open Invitation" tap with floating Play/Mute button.
4. **Telegram Bot Notifications** — Instant Khmer/English RSVP & VIP Open alerts via `t.me/DGInvitationBot`.
5. **Dynamic `og:image` Generator & Custom Domains** — `/api/og/[slug].png` (1200×630) for rich Telegram/Messenger link previews.
6. **Event-Day Guest Check-in QR Scanner** — Reception camera scanner (`/dashboard/events/[id]/checkin`) logging `checkedInAt`.

---

## Section 4: Error & Troubleshooting Reference Map

Use this table to immediately locate the exact file responsible when a runtime error, UI bug, or API issue occurs:

| Error Symptom / Feature | Exact File Path | What to Check & Fix |
| :--- | :--- | :--- |
| **Login / Register fails (400/401/409)** or session cookie not set | `frontend/server/api/auth/login.post.ts`<br>`frontend/server/api/auth/register.post.ts`<br>`frontend/server/utils/auth.ts`<br>`frontend/server/utils/validation.ts` | Check email normalization, `validation.ts` rules, `timingSafeEqual` comparison in `auth.ts`, and `setCookie(event, 'dg_session', ...)` options. |
| **User logged out on refresh or stuck on `/login` when signed in** | `frontend/composables/useAuth.ts`<br>`frontend/pages/login.vue`<br>`frontend/pages/register.vue`<br>`frontend/server/api/auth/me.get.ts` | Verify `useRequestHeaders(['cookie'])` in `useAuth.ts` during SSR, `try/finally` in `logout()`, and auth redirect guards in `login.vue` / `register.vue`. |
| **Mobile navbar drawer doesn't toggle or active link wrong** | `frontend/layouts/default.vue` | Verify `mobileMenuOpen` ref state, `@click="mobileMenuOpen = false"` on mobile links, and `exact-active-class` on `<NuxtLink to="/">`. |
| **Admin KPI Strip or `/api/admin/stats` fails (401/403)** | `frontend/pages/admin/templates.vue`<br>`frontend/server/api/admin/stats.get.ts`<br>`frontend/server/utils/auth.ts` | Ensure logged-in user has `role: 'admin'` (`admin@dg.com` / `admin123`), verify SSR cookie forwarding on `templates.vue`, and check `requireAdmin(event)`. |
| **Admin Template Create / Update / Delete or Ornament/KHQR toggle fails** | `frontend/pages/admin/templates.vue`<br>`frontend/server/api/templates/index.post.ts`<br>`frontend/server/api/templates/[id].put.ts`<br>`frontend/server/api/templates/[id].delete.ts` | Check error banner output from `try/catch`, verify `ornamentStyle` & `sections.khqrGift` fields match `frontend/types/invitation.ts`, and verify soft-archive on delete. |
| **Host Dashboard Edit Event / Schedule / KHQR modal fails to save** | `frontend/pages/dashboard/index.vue`<br>`frontend/server/api/events/[id].put.ts`<br>`frontend/types/invitation.ts` | Check `schedule` array items (`time`, `title`) and `khqrGift` (`enabled`, `bankName`, `accountName`, `accountNumber`, `qrImageUrl`) payload in `PUT /api/events/[id]`. |
| **Bulk CSV Guest Import fails or skips rows** | `frontend/pages/dashboard/events/[id]/guests.vue`<br>`frontend/server/api/events/[id]/guests/bulk.post.ts`<br>`frontend/server/utils/validation.ts` | Verify CSV column format (`prefix,fullName,groupName,phone,maxPax`), header row skipping, host ownership check in `bulk.post.ts`, and max batch size / validation errors returned in response. |
| **CSV Export shows garbled Khmer text in Microsoft Excel** | `frontend/pages/dashboard/events/[id]/guests.vue` | Ensure exported Blob prepends the UTF-8 BOM (`\uFEFF`) before CSV content and uses `type: 'text/csv;charset=utf-8;'` so Excel decodes Khmer Unicode properly. |
| **KHQR Digital Gift (`ចងដៃ`) section not showing on Public Card** | `frontend/pages/i/[slug].vue`<br>`frontend/components/InvitationCardRenderer.vue`<br>`frontend/pages/dashboard/index.vue`<br>`frontend/pages/admin/templates.vue` | Verify BOTH (1) the active template has `config.sections.khqrGift === true` AND (2) the event's `khqrGift.enabled === true` with valid QR image URL / account details, and `pages/i/[slug].vue` passes `:khqr-gift="event.khqrGift"`. |
| **Live Countdown shows hydration warning or wrong time** | `frontend/components/InvitationCardRenderer.vue` | Confirm countdown block is wrapped in `<ClientOnly>`, interval timer is cleared in `onUnmounted`, and `formattedDate` uses deterministic formatting independent of server timezone. |
| **Public Invitation `/i/[slug]?g=...` returns 404, wrong layout, or RSVP fails** | `frontend/pages/i/[slug].vue`<br>`frontend/layouts/blank.vue`<br>`frontend/server/api/invite/[slug].get.ts`<br>`frontend/server/api/invite/[slug]/rsvp.post.ts` | Confirm `definePageMeta({ layout: 'blank' })`, `slug` + `g` (`inviteToken`) match, `preview=1` skips open tracking, and RSVP `guestsCount <= maxPax`. |
| **XAMPP MySQL Import (`database/dg_invitation.sql`) fails** | `database/dg_invitation.sql` | Ensure XAMPP MySQL / MariaDB service is running (port `3306`), use `utf8mb4_unicode_ci` collation, and import via phpMyAdmin (`Import` tab) or `mysql -u root < database/dg_invitation.sql`. If tables exist, drop/recreate the `dg_invitation` database first. |
| **Local JSON Database corrupted or missing seed data** | `frontend/server/utils/db.ts`<br>`frontend/server/data/dg-db.json` | Delete or reset `dg-db.json` to let `db.ts` auto-reseed default Admin (`admin@dg.com`), Demo Host (`user@dg.com`), 3 templates, and demo event `sokha-dara-2026`. |
| **Nuxt build / TypeScript compilation fails** | `frontend/package.json`<br>`frontend/tsconfig.json`<br>`frontend/types/invitation.ts` | Run `npm run build` inside `d:\Xammp\htdocs\DG.theabka\frontend`. Check auto-imported composable/type mismatches against `frontend/types/invitation.ts`. |

---

## Section 5: QC Verification Log

### 5.1 Static Audit & Build Verification (v1.5 Final Sign-Off)
| Check | Command / Scope | Status | Result / Notes |
| :--- | :--- | :--- | :--- |
| Initial Frontend Audit (7 shared files) | Manual code & UX review | **PASS** | All P0 & P1 findings resolved in v1.5 |
| P0 Mobile Nav & Active Link Fix | `frontend/layouts/default.vue` | **PASS** | Mobile hamburger drawer + `exact-active-class` verified |
| v1.5 Backend & Database Deliverables | `database/dg_invitation.sql`, `bulk.post.ts`, `stats.get.ts`, `auth.ts`, `validation.ts` | **PASS** | All Nitro API routes & chunks compiled cleanly (`bulk.post.mjs` 2.85 kB, `stats.get.mjs` 775 B) |
| v1.5 Host Dashboard & Guest CSV Workbench | `pages/dashboard/index.vue`, `pages/dashboard/events/[id]/guests.vue` | **PASS** | Edit Event + Schedule + KHQR modal, Bulk CSV Import, UTF-8 BOM CSV Export compiled cleanly |
| v1.5 Public Card, KHQR & Live Countdown | `InvitationCardRenderer.vue`, `pages/i/[slug].vue`, `layouts/blank.vue` | **PASS** | Distinct ornaments, `<ClientOnly>` countdown, KHQR `ចងដៃ` section compiled cleanly |
| v1.5 Admin Studio & Auth Polish | `pages/admin/templates.vue`, `useAuth.ts`, `login.vue`, `register.vue` | **PASS** | Live KPI strip, `ornamentStyle` + `khqrGift` controls, SSR cookie forwarding, auth redirects |
| **Final Nuxt 3 Production Build (v1.5)** | `npm run build` in `d:\Xammp\htdocs\DG.theabka\frontend` | **PASS (Exit Code 0)** | **Nuxt 3.21.11 / Nitro 2.14.0 / Vite 7.3.8 / Vue 3.5.48** — Client built in `3.38s` (229 modules), Server built in `2.45s` (108 modules), Nitro `node-server` built cleanly (`2.87 MB` / `703 kB gzip`). Zero errors. |

### 5.2 Runtime Smoke Test Checklist (Local Dev / Preview)
Run `cd frontend && npm run dev` (or `node .output/server/index.mjs`) to interactively verify:
- [ ] `GET /` renders Landing Page + Published Templates Gallery (`200 OK`)
- [ ] `POST /api/auth/login` signs in Demo Host (`user@dg.com` / `user123`) & Demo Admin (`admin@dg.com` / `admin123`); visiting `/login` while signed in redirects automatically
- [ ] `GET /admin/templates` shows live Platform KPI strip from `/api/admin/stats`, edits `ornamentStyle` + `khqrGift` with instant mobile preview
- [ ] `GET /dashboard` edits Event + Schedule + KHQR Digital Gift; `/dashboard/events/[id]/guests` runs Bulk CSV Import & UTF-8 BOM Excel CSV Export
- [ ] `GET /i/sokha-dara-2026?g=sokhdara01` renders ornaments, live `<ClientOnly>` countdown, KHQR Digital Gift (`ចងដៃ`), RSVP form, and live Wishes Wall
- [ ] XAMPP MySQL import (`database/dg_invitation.sql`) executes cleanly in phpMyAdmin / MySQL 8


---

## 6. v2 Backend Expansion & Live XAMPP MySQL Sync

### New Backend & UI Files Added
| File | Responsibility |
|---|---|
| `frontend/.env` & `frontend/.env.example` | XAMPP MySQL (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`) & session/password secrets |
| `frontend/server/utils/mysql.ts` | `mysql2/promise` pool, auto-database & 5-table creation (`utf8mb4`), transactional `syncSnapshotToMySql()`, and live `getMySqlStatus()` |
| `frontend/server/plugins/mysql-init.ts` | Nitro startup plugin connecting to XAMPP MySQL and syncing initial data on server boot |
| `frontend/server/api/upload.post.ts` | Authenticated multipart media upload (`PNG`, `JPG`, `WEBP`, `MP3`, max 8 MB) to `frontend/public/uploads/` |
| `frontend/server/api/admin/db-status.get.ts` | Live XAMPP MySQL connection health & table row counts (`requireAdmin`) |
| `frontend/server/api/admin/users/{index.get,[id].put,[id].delete}.ts` | Admin Users management API (list users + event counts, role toggle with self-demotion guard, delete with cascade) |
| `frontend/server/api/events/[id]/guests/checkin.post.ts` | Event-Day Reception Guest Check-In API (parses QR URL or raw token, records `checkedInAt`) |
| `frontend/pages/admin/users.vue` | Admin Users Management & Live XAMPP MySQL Health Dashboard |
| `frontend/pages/dashboard/events/[id]/checkin.vue` | Event-Day Reception QR / Token Check-In Scanner & Arrival List |

### Additional Error & Troubleshooting Reference
| Symptom / Error | File to Inspect | What to Check / Fix |
|---|---|---|
| XAMPP MySQL shows `Fallback Mode (db.json)` | `frontend/server/utils/mysql.ts`, `frontend/.env` | Ensure MySQL is running in XAMPP Control Panel on `127.0.0.1:3306` and `.env` credentials match `root` / password. |
| File upload returns `400 Unsupported file type` or `8 MB limit` | `frontend/server/api/upload.post.ts` | Only `PNG`, `JPG`, `WEBP`, and `MP3` up to 8 MB are allowed; uploaded files save to `frontend/public/uploads/`. |
| Guest Check-In says `No guest found for token` | `frontend/server/api/events/[id]/guests/checkin.post.ts`, `frontend/pages/dashboard/events/[id]/checkin.vue` | Ensure the QR link or token belongs to the currently selected event ID (`?g=<inviteToken>`). |
| Cannot demote or delete own Admin account | `frontend/server/api/admin/users/[id].put.ts`, `[id].delete.ts` | Intentional safety guard — sign in with another Admin account to modify that account. |


---

## 7. Architecture & Standards Audit (Fixes Applied)

| # | Non-Standard Issue Found | Standard Fix Applied | File(s) Updated |
|---|---|---|---|
| 1 | `db.json` overwrote XAMPP MySQL on restart | Added `loadSnapshotFromMySql()` so MySQL is loaded as the single source of truth on startup whenever rows exist | `frontend/server/utils/mysql.ts`, `frontend/server/plugins/mysql-init.ts` |
| 2 | `GET /api/templates?all=1` exposed draft templates publicly | Restricted `?all=1` to authenticated `admin` role via `getSessionUser(event)` | `frontend/server/api/templates/index.get.ts` |
| 3 | `/dashboard/events/[id]/checkin` threw raw 401 when logged out | Added `useAuth()` guard + clean Sign In Required UI | `frontend/pages/dashboard/events/[id]/checkin.vue` |
| 4 | Duplicate user nav links (`Me` + `Event Studio`) & raw `(/me)` text on Home CTA | Simplified main nav to `Templates`, `Me`, plus Admin-only tabs; cleaned button label to `My Orders & Events` | `frontend/layouts/default.vue`, `frontend/pages/index.vue` |
| 5 | `Royal Burgundy Luxury Suite` RSVP form didn't persist to MySQL | Passed `slug` + `token` to template iframe and hooked form submit to `POST /api/invite/{slug}/rsvp` | `frontend/pages/i/[slug].vue`, `frontend/public/templates/royal-burgundy/index.html` |


---

## Continuous PM-Dispatched Sprint Log (2026-12-19)

### Sprint Completed (Auto-Dispatched by PM -> FE / BE / QA)
1. **PM Rules Upgraded (`.antigravity/rules.md`):** Added **Continuous Product Discovery & Auto-Dispatch** so the Manager automatically audits the app, identifies the next highest-impact improvement, and dispatches Frontend, Backend, and QA/QC continuously.
2. **Direct Template Photo Replacement (`royal-burgundy/index.html`, `InvitationCardRenderer.vue`, `pages/me.vue`, `pages/dashboard/index.vue`):**
   - Uploaded user photos directly replace Hero Cover (`#1`), Love Story (`#2`), Closing Silhouette (`Last`), and all `#gallery` + lightbox items, hiding all leftover sample couple photos.
   - Added slot badges (`1. Hero Cover`, `2. Love Story`, `Gallery`, `Closing`) and `←` / `→` photo reordering in `/me` and `/dashboard`.
3. **Universal HTML Template Bridge (`frontend/public/templates/dg-bridge.js`, `pages/admin/templates.vue`):**
   - Any Admin-uploaded custom HTML template can now include `<script src="/templates/dg-bridge.js"></script>` to automatically inherit guest personalization, parents banner, couple names, venue, date, direct photo replacement, and live RSVP sync.
4. **Live Mobile Card Preview in `/me` Create Order Modal (`frontend/pages/me.vue`):**
   - Hosts can click **Live Card Preview** right inside the Create Order modal to see their pre-filled Khmer details and replaced photos rendered live inside the selected template before saving.
5. **QA/QC Verification Verdict: `GO` (0 P0, 0 P1)**
   - Backend: `php artisan test` -> `3 passed (35 assertions)`.
   - Frontend Live Browser: `/templates/dg-bridge.js` (`HTTP 200`), `/me` Live Card Preview side-by-side (`0` console errors, `0` failed requests across 50 requests).

### Next-Sprint Manager Backlog (Ready for Auto-Dispatch)
1. **Live Preview inside `/dashboard` Edit Event Modal** — Mirror the `/me` Live Card Preview toggle inside Edit Event so hosts can also preview schedule, KHQR gift, and photo edits live before saving.
2. **1-Click Template ZIP Uploader in Admin Studio** — Allow Admins to upload a `.zip` HTML template bundle directly from `/admin/templates` and auto-extract it into `frontend/public/templates/<slug>/` with `dg-bridge.js` injected automatically.
3. **Guest RSVP Analytics & CSV/Excel Attendance Report** — Add a downloadable Checked-In + Attending + Wishes summary sheet for wedding reception staff on `/dashboard/events/[id]/checkin`.
4. **Telegram Bot Notification Webhook** — Optional host notification whenever a guest submits a new RSVP or congratulatory wish.

### Sprint 2 Completed (2026-12-19 — Full QA Bug Sweep + Manager Backlog Delivery)
1. **Royal Burgundy Public Card Complete Dynamic Overhaul (`i/[slug].vue`, `royal-burgundy/index.html`, `royal-burgundy/script.js`):**
   - Eliminated 100% of leftover demo data (`K & H`, `Kristian & Hatha`, `Christchurch`, `New Zealand`, NZ phone numbers, NZ map links, NZ `.ics` export).
   - Fixed live countdown timer (`script.js`) to count down to the event's real `isoDate` (`08 DAYS` ticking live for Dec 27, 2026).
   - Added real MySQL-backed **KHQR Digital Gift + RSVP Form + Live Wishes Wall** directly below full-suite custom HTML templates.
2. **Dashboard Edit Event Upgrade (`pages/dashboard/index.vue`):**
   - Fixed `/me` → `/dashboard?edit=<id>` instant navigation & auto-opening of the target event's Edit modal.
   - Added **Couple & Parents (`មាតាបិតាទាំងសងខាង`)** editing + **Live Mobile Card Preview** side-by-side inside Edit Event modal.
   - Synced SSR state with `useState` + deterministic `formatDate` to eliminate SSR hydration mismatches.
3. **Reception Attendance & Wishes CSV Report (`pages/dashboard/events/[id]/checkin.vue`):**
   - Added 1-click **Export Attendance & Wishes (.csv)** with UTF-8 BOM for Khmer Excel compatibility.
4. **Admin 1-Click HTML Template `.zip` Uploader (`UploadController::storeTemplateZip`, `routes/api.php`, `pages/admin/templates.vue`):**
   - Admin-only RBAC endpoint with strict Zip Slip protection & safe static extension allowlist; extracts into `frontend/public/templates/<slug>/`, auto-injects `/templates/dg-bridge.js`, and auto-fills `customHtmlUrl` + `thumbnailUrl`.
5. **QA/QC Verdict: `GO` (0 P0, 0 P1)** — `php artisan test` (`3 passed, 35 assertions`), Pint clean, and all live browser flows verified on `http://localhost:3000`.

### Sprint 3 Completed (2026-12-19 — Wishes Wall, Banquet Headcount, Event Link & Automated Security Tests)
1. **Wishes & RSVPs Wall + Confirmed Banquet Headcount + Copy Event Link (`pages/dashboard/events/[id]/guests.vue`):**
   - Added **Guest List / Wishes & RSVPs** tab switcher with a card wall displaying each guest's RSVP status, confirmed pax, Khmer/English congratulatory wish, and total **Confirmed Banquet Headcount**.
   - Added 1-click **Copy Event Link** button in the Guests header for instant public sharing.
2. **Expanded Backend Automated Feature Test Suite (`backend/tests/Feature/DgInvitationApiTest.php`):**
   - Added `test_wedding_details_gallery_and_admin_template_zip_upload` testing Parents/WeddingDetails CRUD, Gallery reordering, Admin-only RBAC (`403` for hosts), live `.zip` extraction, `dg-bridge.js` auto-injection, and Zip Slip (`../evil.php`) rejection.
   - Result: `4 passed (46 assertions)`, Laravel Pint clean.
3. **QA/QC Verdict: `GO` (0 P0, 0 P1, 0 Console Errors)**
   - Verified `/dashboard?edit=2` (`0` console errors — hydration warning eliminated) and `/dashboard/events/1/guests` (`0` console errors — Wishes Wall & Copy Event Link verified live).

### Overnight Autonomous Goal Sprints 4–7 Completed (2026-12-19)
1. **Sprint 4 — Telegram Instant RSVP Alerts (BE + FE):**
   - Migration `2026_12_19_133500_add_telegram_alerts_to_events_table.php` (forward + rollback verified on MySQL).
   - `App\Services\TelegramNotifier` (safe 4s timeout, Khmer/English formatted HTML RSVP alert on `POST /api/invite/{slug}/rsvp`).
   - `POST /api/events/{event}/telegram-test` owner-authorized test alert endpoint + Edit Event UI panel in `frontend/pages/dashboard/index.vue`.
   - Security verified: `telegramBotToken` & `telegramChatId` are returned ONLY to the authenticated owner and **never leaked** on `GET /api/invite/{slug}`.
2. **Sprint 5 — Mobile-First UX, Printable Event QR Poster & 5th Luxury Template:**
   - Added **Mobile App-Style Bottom Navigation Bar** (`frontend/layouts/default.vue`) for `< 768px` viewports and cleaned customer footer branding.
   - Added **Printable Reception Event QR Poster** modal (`Download QR PNG` + `Print Standee`) in `frontend/pages/dashboard/events/[id]/guests.vue`.
   - Seeded 5th active luxury template **`Angkor Emerald Royal`** (`angkor-emerald-royal`) in `DatabaseSeeder.php` and live MySQL.
3. **Sprint 6 — Admin Template Duplicate & 6-Card Conversion Funnel:**
   - Added 1-click **Duplicate** template action in `frontend/pages/admin/templates.vue`.
   - Enriched `GET /api/admin/stats` (`AdminController.php`) with `sentGuests`, `checkedInGuests`, and `rsvpRate` (%) rendered in a 6-card Admin KPI strip.
4. **Sprint 7 — Full Automated & Live E2E QA Sign-Off (`GO` — 0 P0, 0 P1, 0 Console Errors):**
   - **Backend:** `php artisan test` → `4 passed (59 assertions)`, Laravel Pint `passed`, `.env` untracked in Git.
   - **Live Browser (1440px Desktop & 390px Mobile):** 6/6 core routes (`Home`, `Dashboard Edit`, `Guests + QR Poster + Wishes Wall`, `Check-In CSV`, `Admin Templates`, `Public Royal Burgundy Card`) **PASS** with **0 console errors** and **0 horizontal overflow**.
