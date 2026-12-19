# DG Invitation (`DG.theabka`)

**DG Invitation** is a modern **Digital Invitation Platform** where users can register, pick a customizable invitation UI template, manage their invited guest list (CRUD), and send personalized invitations **one-by-one (self-by-self)** with tracking—while administrators can **CRUD invitation UI templates** dynamically from an Admin Panel.

---

## Project Documentation Index

| # | Document | Description |
|---|---|---|
| 01 | [Requirements & User Flows](./docs/01-requirements-and-user-flows.md) | Vision, user roles, core features (User Join, Guest CRUD, Self-by-Self Send, Admin Template UI CRUD), and user journeys. |
| 02 | [System Architecture & Database](./docs/02-system-architecture-and-database.md) | Recommended tech stack (**Nuxt.js (Vue 3) Frontend** + Laravel/Nitro API + MySQL), architecture diagram, full SQL schema, template JSON engine, and API/Route map. |
| 03 | [Step-by-Step Implementation Guide](./docs/03-step-by-step-implementation-guide.md) | Hands-on engineering walkthrough from workspace setup to launch (Steps 1–8). |
| 04 | [Project Plan & Roadmap](./docs/04-project-plan-and-roadmap.md) | 6-week timeline, sprint breakdown, deliverables, risk management, and MVP vs. v2 roadmap. |
| 05 | [Agent Worklog & Troubleshooting](./docs/05-agent-worklog-and-troubleshooting.md) | Multi-agent ownership map, completed work log, exact error-to-file troubleshooting reference, and QC build verification results. |
| 06 | [Manager Review & Improvements](./docs/06-manager-review-and-improvements.md) | Product & Engineering Manager audit, Team Board, UI/UX review, and prioritized v1.5 / v2 improvement roadmap. |
| 07 | [QA & QC Standard & Release Sign-Off](./docs/07-qa-qc-standard-and-signoff.md) | QA/QC Engineer JD, severity rules (P0–P3), bug report template, 18/18 API/Security test log, and sign-off checklist. |
| 08 | [Multi-Role Team JDs & Automation Pack](./docs/08-team-roles-and-automation-pack.md) | 4-Role JDs (PM, FE, BE, QA/QC), automated `.antigravity/rules.md`, CI workflow, and `/pm`, `/fe-qc`, `/be-qc`, `/qa-release` triggers. |

## Quick Start (Local Development)

```bash
cd frontend
npm install
npm run dev
```

Open `http://localhost:3000` in your browser. The local Nitro server auto-seeds `frontend/server/data/dg-db.json` with sample templates, a demo event (`sokha-dara-2026`), and demo accounts:

| Role | Email | Password | Access |
|---|---|---|---|
| **Admin** | `admin@dg.com` | `admin123` | Admin Template UI Studio (`/admin/templates`) + Platform Stats |
| **Host (User)** | `user@dg.com` | `user123` | Host Event Dashboard (`/dashboard`) + Guest CRUD & Self-by-Self Sending |

> **Live Guest Card Demo:** `http://localhost:3000/i/sokha-dara-2026?g=sokhdara01&preview=1`

## Review Presentation Deck

- **Interactive HTML Slides (16:9):** [`out/DG-Invitation-Review-Deck.html`](./out/DG-Invitation-Review-Deck.html) *(Open in any browser — use Arrow keys / Space to present)*
- **Printable / Shareable PDF:** [`out/DG-Invitation-Review-Deck.pdf`](./out/DG-Invitation-Review-Deck.pdf)

---

## Core Capabilities at a Glance

1. **User Onboarding & Event Creation** — Users sign up, create an event (Wedding / Birthday / Ceremony), fill in event details, and choose a UI template.
2. **Guest (Invitationer) CRUD** — Full Create, Read, Update, Delete management for invited guests with search, grouping (Family, VIP, Friends), and status tracking.
3. **Self-by-Self Personalized Sending** — Every guest receives a unique personalized link (`?g=<token>`). Hosts send invitations one-by-one via Copy Link, Telegram, Messenger, WhatsApp, or QR Code, and track `Not Sent → Sent → Opened → RSVP`.
4. **Admin Template UI CRUD** — Admins create, preview, edit, publish/unpublish, and safely archive invitation UI templates (theme colors, typography, background assets, layout sections, and custom CSS/HTML structure).
