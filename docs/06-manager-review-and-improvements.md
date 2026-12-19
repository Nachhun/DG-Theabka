# 06. Product & Engineering Manager Review, UI/UX Approval & System Improvements

> **Document Owner:** Product & Engineering Manager — DG Invitation (`DG.theabka`)  
> **Review Scope:** Requirements alignment, multi-agent task governance, Nuxt.js 3 UI/UX review & approval, and v1.5 / v2 product & architecture roadmap tailored for Cambodian digital invitations.  
> **Review Date:** 2026-12-19

---

## 1. Executive Verdict

**Overall MVP + v1.5 Status:** **APPROVED — All P0 Blockers, P1 Polish Items, and Key v1.5 Features (KHQR Digital Gift `ចងដៃ`, Bulk CSV Guest Import/Export, XAMPP MySQL 8 Schema) Are Complete and Verified via Clean Nuxt 3 Production Build.**

- **Standout Strengths:**
  - The **Public Personalized Guest Card** (`frontend/pages/i/[slug].vue` + `frontend/components/InvitationCardRenderer.vue`) is production-ready: mobile-first, bilingual Khmer/English, dynamic SSR Open Graph tags, distinct `ornamentStyle` motifs, live `<ClientOnly>` countdown timer, **KHQR Digital Gift (`ចងដៃ`)** section, token-gated RSVP with `maxPax` stepper, and a live Guest Wishes Wall.
  - The **Host Dashboard & Guest Workbench** (`frontend/pages/dashboard/index.vue` + `frontend/pages/dashboard/events/[id]/guests.vue`) delivers KPI visibility, visual mini-card template picker, **Edit Event + Schedule + KHQR modal**, full Guest CRUD, **Bulk CSV Guest Import**, **UTF-8 BOM Excel-safe CSV Export**, and 1-click Copy / Telegram / WhatsApp / QR self-by-self sending.
  - The **Admin Template Studio** (`frontend/pages/admin/templates.vue`) displays live **Platform KPIs** from `GET /api/admin/stats`, `ornamentStyle` + `khqrGift` toggles, SSR cookie forwarding, error alerts, and instant Vue reactive mobile preview.
- **Previously Blocking Items — All Resolved:**
  1. ~~Complete the Guest CRUD & Self-by-Self Sending Workbench (`frontend/pages/dashboard/events/[id]/guests.vue`)~~ — **DONE** (+ Bulk CSV Import & UTF-8 BOM CSV Export).
  2. ~~Add a Mobile Navigation Drawer/Menu in `frontend/layouts/default.vue`~~ — **DONE** (+ `exact-active-class` fix).
  3. ~~Close error-handling, SSR cookie-forwarding, and ornament/countdown gaps in `admin/templates.vue` and `InvitationCardRenderer.vue`~~ — **DONE**.

---

## 2. Team Task Assignment Board

| Specialist Role | Scope & Owned Files | Current Deliverables | Status |
| :--- | :--- | :--- | :--- |
| **Product & Engineering Manager** | Product vision, cross-team governance, UI/UX design review & approval, Cambodian market research, sprint prioritization (`docs/06-manager-review-and-improvements.md`) | Completed full UI/UX audit across all built Nuxt 3 pages, approval matrix, v1.5/v2 improvement specs, and next-sprint assignments | **Completed** |
| **Backend Specialist** | Nitro REST APIs, cookie auth, validation, JSON DB persistence & seeding, admin stats, Bulk CSV API, XAMPP MySQL schema (`frontend/server/**`, `database/dg_invitation.sql`) | Auth (`login`, `register`, `logout`, `me`), Templates CRUD + safe archive, Events CRUD, Guests CRUD + `bulk.post.ts`, Public invite + open tracking + RSVP, `GET /api/admin/stats`, `database/dg_invitation.sql` | **DONE (v1.5)** |
| **Frontend Host Specialist** | Host Event Dashboard, Template picker, Event + Schedule + KHQR editor, Guest (Invitationer) CRUD, Bulk CSV Import/Export, Self-by-Self Sending Workbench (`frontend/pages/dashboard/**`) | `pages/dashboard/index.vue` (KPIs, Create/Edit Event + Schedule + KHQR, Change Template, Delete) & `pages/dashboard/events/[id]/guests.vue` (Guest CRUD, Bulk CSV Import, UTF-8 BOM CSV Export, Self-by-Self Send + QR modal) | **DONE (v1.5)** |
| **Frontend Public Specialist** | Public personalized invitation route, bilingual RSVP form, Guest Wishes Wall, KHQR Digital Gift, live countdown, ornament motifs (`frontend/pages/i/[slug].vue`, `layouts/blank.vue`, `InvitationCardRenderer.vue`) | Full `/i/[slug]?g=token` experience, bilingual RSVP, live Wishes Wall, KHQR Digital Gift (`ចងដៃ`), live `<ClientOnly>` countdown, ornament motifs, `?preview=1`, SSR `useSeoMeta` | **DONE (v1.5)** |
| **QC & Documentation Specialist** | Static code & UX audit, Nuxt production build verification, living worklog, troubleshooting map & README (`docs/05-agent-worklog-and-troubleshooting.md`, `README.md`) | Initial audit, P0 & v1.5 verification, final `npm run build` Exit Code 0 sign-off, finalized docs 05/06 & README | **DONE (v1.5)** |

---

## 3. UI/UX Review & Approval Checklist

Each area was evaluated directly against the built Nuxt.js 3 source files in `frontend/`.

| Evaluation Area | Files Reviewed | Verdict | Strengths Observed | Required Polish / Action Items |
| :--- | :--- | :---: | :--- | :--- |
| **1. Visual Hierarchy & Branding** | `pages/index.vue`, `layouts/default.vue`, `pages/login.vue`, `pages/register.vue` | **Approve (Minor Polish)** | Cohesive Royal Blue (`blue-700`) + Khmer Gold (`amber-500`) palette; clean `rounded-2xl` card hierarchy; crisp contrast on dark hero and light workspaces. | 1) On `pages/index.vue`, show a primary **"Go to My Dashboard"** CTA when `user` is already signed in.<br>2) Change `active-class` to `exact-active-class` on `<NuxtLink to="/">` in `layouts/default.vue` so "Home" doesn't stay active on `/dashboard` or `/admin/templates`.<br>3) Redirect logged-in users away from `/login` and `/register`. |
| **2. Mobile Ergonomics** | `layouts/default.vue`, `pages/dashboard/index.vue`, `pages/i/[slug].vue` | **Needs Polish (Blocker)** | Public guest card (`pages/i/[slug].vue`) has excellent touch ergonomics: full-width pill CTAs, 2-column attendance buttons, and `h-9 w-9` stepper controls. | 1) **Critical:** `layouts/default.vue` hides `<nav class="hidden md:flex">` on mobile with no hamburger drawer—mobile hosts cannot switch between Dashboard, Admin Studio, and Home.<br>2) Replace non-standard `backdrop-blur-xs` in `pages/dashboard/index.vue` with Tailwind's `backdrop-blur-sm`. |
| **3. Khmer / English Typography & Ergonomics** | `nuxt.config.ts`, `assets/css/main.css`, `InvitationCardRenderer.vue`, `pages/i/[slug].vue` | **Approve (Minor Polish)** | Proper Google Fonts loading (`Noto Sans Khmer`, `Noto Serif Khmer`, `Plus Jakarta Sans`, `Playfair Display`) and `.kh-text` (`line-height: 1.55`) prevent Khmer subscript (`ជើង`) clipping. | 1) Add optional `Moul` / `Koulen` Khmer display font for formal wedding headers.<br>2) Fix potential SSR hydration mismatch in `InvitationCardRenderer.vue` (`formattedDate` uses `toLocaleString('en-US')` without explicit `timeZone`) and support Khmer date formatting.<br>3) Add bilingual Khmer/English labels or a `KH / EN` toggle on Host Dashboard & Auth pages to match the public card's bilingual polish. |
| **4. Admin Template Studio UX** | `pages/admin/templates.vue`, `InvitationCardRenderer.vue` | **Needs Polish** | Intuitive 3-column studio (List → Editor → Live Mobile Preview) with real-time Vue reactivity, usage counters (`eventsCount`), and safe-archive confirmation. | 1) Display platform KPIs from `GET /api/admin/stats` at the top of `/admin/templates`.<br>2) Add `ornamentStyle` (`khmer-gold`, `minimal-line`, `floral-blush`) selector and render matching SVG/CSS ornaments in `InvitationCardRenderer.vue`.<br>3) Add `try/catch` error alerts on CRUD actions and forward SSR `cookie` headers in `loadTemplates()`.<br>4) Add **Duplicate Template** action and **Mobile / Desktop** preview toggle. |
| **5. Host Event & Self-by-Self Sending UX** | `pages/dashboard/index.vue`, `pages/dashboard/events/[id]/guests.vue` *(pending)* | **Conditional Approve** | `pages/dashboard/index.vue` has clear aggregate & per-event KPIs, template color strips, visual mini-card template picker, and safe delete modal with guest-count warning. | 1) Finish `pages/dashboard/events/[id]/guests.vue` with inline quick-add guest row, search/group/status filters, customizable Khmer/EN greeting template (`{prefix}`, `{name}`, `{event_title}`, `{invite_url}`), and 1-click Copy / Telegram / WhatsApp / QR modal with auto `Mark as Sent`.<br>2) Add an **Edit Event & Schedule** modal on `pages/dashboard/index.vue` so hosts can edit venue, date, map link, and ceremony timeline after creation. |
| **6. Public Guest Card & RSVP UX** | `pages/i/[slug].vue`, `InvitationCardRenderer.vue` | **Approve** | Standout MVP quality: distraction-free `blank` layout, `?preview=1` badge, graceful bilingual 404, personalized SSR `useSeoMeta` Open Graph tags, already-responded banner, `maxPax`-capped stepper, and live Guest Wishes Wall. | 1) Upgrade `config.sections.countdown` in `InvitationCardRenderer.vue` from a static date string to a live Days/Hours/Minutes/Seconds countdown (`<ClientOnly>`).<br>2) Add **Add to Calendar (`.ics` / Google Calendar)** button next to Google Maps.<br>3) Add `ogImage` to `useSeoMeta` so Telegram & Facebook Messenger show a visual invitation thumbnail. |

---

## 4. Researched System Improvement Ideas (v1.5 & v2 Roadmap)

Cambodian digital invitations (especially weddings, engagements, and housewarmings) have distinct cultural and mobile usage patterns—dominated by **Telegram**, **Facebook Messenger**, **Bakong KHQR**, and **200–600+ guest lists**. Below are high-impact upgrades ranked by product value:

### 4.1 KHQR Digital Gift Envelope (`ចងដៃ` / Bakong KHQR) — *High Impact, Cambodia-Specific Differentiator*
- **Problem:** Guests living abroad or unable to attend in person frequently ask hosts for bank QR codes via private chat.
- **Solution:** Add a toggleable `khqrGift` section in `TemplateUiConfig` and event settings where hosts upload their **KHQR / ABA / ACLEDA** QR image (USD & KHR) and account display name. On the public card, guests can tap **"Send Digital Gift / ចងដៃ"**, scan or save the QR image in 1 tap, and optionally attach a congratulatory wish.
- **Monetization Potential:** Premium feature tier for wedding packages.

### 4.2 Bulk Excel / CSV Guest Import & RSVP Export — *High Impact for Large Weddings*
- **Problem:** Entering 300–500 Cambodian wedding guests one-by-one is tedious; families usually prepare guest lists in Excel or Google Sheets.
- **Solution:**
  - **Import:** Upload `.csv` / `.xlsx` with automatic column mapping (`Prefix`, `Full Name`, `Group`, `Phone`, `Max Pax`), duplicate name/phone warnings, and instant batch `inviteToken` generation.
  - **Export:** 1-click export of Guest List + Delivery Status + RSVP Attendance + Seat Count + Wishes to `.xlsx` for catering and table-seating planning.

### 4.3 Telegram Bot Instant RSVP & VIP Open Alerts — *High Engagement*
- **Problem:** Hosts constantly refresh the dashboard to check if guests opened their invitation or confirmed attendance.
- **Solution:** Connect a lightweight **DG Invitation Telegram Bot**. Hosts link their Telegram chat via a 1-time deep link (`t.me/DGInvitationBot?start=<token>`). Whenever a guest submits an RSVP (or a VIP guest opens their link), the bot pushes an instant Khmer/English notification with guest name, attendance, seat count, and wish message.

### 4.4 Background Wedding Music Toggle + Pre-Wedding Photo Gallery Carousel — *High Emotional Appeal*
- **Problem:** Modern Cambodian digital invitations are expected to feel celebratory and visual, not just text cards.
- **Solution:**
  - **Audio:** Optional ambient instrumental track (traditional Pinpeat or romantic acoustic) with a floating Play/Mute button. Starts only after the guest taps **"Open Invitation"** (complying with iOS Safari / Android Chrome autoplay policies).
  - **Photo Gallery:** Swipeable pre-wedding photo carousel (4–12 compressed WebP images) with full-screen lightbox and lazy loading to preserve `< 2s` mobile load times.

### 4.5 Custom Domain / Branded Short Links & Dynamic OG Preview Cards — *High Shareability*
- **Problem:** Long URLs or text-only link previews look less trustworthy in Telegram and Facebook Messenger.
- **Solution:**
  - Support clean short paths (`dg.theabka.com/i/sokha-dara?g=a8f3k2`) and optional custom domains for premium events.
  - Add a Nitro endpoint (`/api/og/[slug].png`) using Satori/Sharp to dynamically render a 1200×630 Open Graph preview image featuring the couple's names, event date, and template color palette so every Telegram/Messenger share displays a crisp card preview.

### 4.6 Event-Day Guest Check-In QR Scanner — *Operations & Venue Value*
- **Problem:** Reception desks struggle to track arriving guests, VIP seating, and actual headcount vs. RSVP.
- **Solution:** Render a personal Check-in QR on each guest's opened invitation (linked to `inviteToken`). Provide a mobile-friendly `/dashboard/events/[id]/checkin` camera scanner page for reception staff to scan guests in, view `groupName` (`VIP`, `Family`) + `maxPax`, and log `checkedInAt`.

### 4.7 Production Infrastructure Migration Path (MySQL + S3/R2 + Security Hardening) — *Scale & Reliability*
- **Database:** Migrate from local JSON (`frontend/server/data/dg-db.json`) to **MySQL 8 (`utf8mb4_unicode_ci`)** using Prisma or Drizzle, matching the normalized schema in [`docs/02-system-architecture-and-database.md`](file:///d:/Xammp/htdocs/DG.theabka/docs/02-system-architecture-and-database.md).
- **Media Storage:** Store template thumbnails, cover photos, pre-wedding galleries, and KHQR images on **Cloudflare R2** (zero egress fees) or AWS S3 with automatic WebP resizing.
- **Security Hardening:**
  - Upgrade password hashing to `scrypt` / `argon2id` with per-user salts.
  - Enforce `HttpOnly`, `SameSite=Lax`, and `Secure` session cookies in production.
  - Add rate limiting on `/api/auth/*` and `/api/invite/[slug]/rsvp`.
  - Gate demo quick-fill buttons on `pages/login.vue` behind `runtimeConfig.public.demoMode`.

---

## 5. Prioritized Next-Sprint Action Items (by Specialist Role)

### P0 — Must Complete Before MVP Sign-Off (ALL DONE)
| Priority | Owner | Task | Target File(s) | Status |
| :---: | :--- | :--- | :--- | :---: |
| **P0** | **Frontend Host** | Complete Guest CRUD + Self-by-Self Sending Workbench (inline add/edit/delete, search/group/status filters, editable greeting template, Copy / Telegram / WhatsApp / QR modal, auto `Mark as Sent`). | `frontend/pages/dashboard/events/[id]/guests.vue` | **DONE** |
| **P0** | **Frontend Host / Orchestrator** | Add mobile hamburger navigation drawer & fix `exact-active-class` on Home link. | `frontend/layouts/default.vue` | **DONE** |
| **P0** | **QC & Docs** | Run `npm run build`, verify all routes & chunks compile cleanly, and finalize Section 5 of `docs/05-agent-worklog-and-troubleshooting.md`. | `docs/05-agent-worklog-and-troubleshooting.md` | **DONE** |

### P1 — Sprint 2 Polish & Core v1.5 Deliverables (DONE)
| Priority | Owner | Task | Target File(s) | Status |
| :---: | :--- | :--- | :--- | :---: |
| **P1** | **Frontend Host** | Add **Edit Event + Schedule + KHQR Digital Gift** modal on Host Dashboard. | `frontend/pages/dashboard/index.vue` | **DONE** |
| **P1** | **Frontend Admin** | Wire `GET /api/admin/stats` live Platform KPI strip into `/admin/templates`, add `ornamentStyle` selector, KHQR toggle, `try/catch` error alerts, and SSR cookie forwarding. | `frontend/pages/admin/templates.vue` | **DONE** |
| **P1** | **Frontend Public** | Render distinct `ornamentStyle` motifs, live `<ClientOnly>` countdown timer, deterministic date formatting, KHQR Digital Gift (`ចងដៃ`) section, and envelope toggle fix. | `frontend/components/InvitationCardRenderer.vue`, `frontend/pages/i/[slug].vue` | **DONE** |
| **P1** | **Auth & UX** | Add `try/finally` logout safety in `useAuth.ts` and auto-redirect already-authenticated users from `/login` and `/register`. | `frontend/composables/useAuth.ts`, `frontend/pages/login.vue`, `frontend/pages/register.vue` | **DONE** |
| **P1 / v1.5** | **Backend + Frontend Host** | Bulk CSV Guest Import API (`bulk.post.ts`) + Bulk CSV Import modal + 1-click UTF-8 BOM Excel-safe CSV Export. | `frontend/server/api/events/[id]/guests/bulk.post.ts`, `frontend/pages/dashboard/events/[id]/guests.vue` | **DONE** |
| **P1 / v1.5** | **Backend** | Production-ready XAMPP MySQL 8 (`utf8mb4_unicode_ci`) schema script. | `database/dg_invitation.sql` | **DONE** |

### P2 — Future v2 Backlog (Next Release)
| Priority | Owner | Task | Scope | Status |
| :---: | :--- | :--- | :--- | :---: |
| **P2 (v2)** | **Backend + Frontend Public** | Background Wedding Music toggle + Pre-Wedding Photo Gallery carousel + Cloudflare R2 / AWS S3 media uploads. | `TemplateUiConfig` extension + R2/S3 upload service | **Backlog** |
| **P2 (v2)** | **Backend** | Telegram Bot instant RSVP & VIP Open notifications (`t.me/DGInvitationBot`). | Nitro webhook + Telegram Bot API | **Backlog** |
| **P2 (v2)** | **Backend** | Dynamic 1200×630 Open Graph preview image generator (`/api/og/[slug].png`) + Custom Domains. | Satori/Sharp Nitro route | **Backlog** |
| **P2 (v2)** | **Backend + Frontend Host** | Event-Day Guest Check-in QR Scanner (`/dashboard/events/[id]/checkin`) + Live MySQL Prisma/Drizzle adapter + API rate limiting. | Camera QR scanner + ORM migration | **Backlog** |
