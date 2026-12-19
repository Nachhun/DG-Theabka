# 04. Project Plan & Roadmap — DG Invitation

## 1. Delivery Timeline Overview (6 Weeks — MVP Launch)

| Phase | Timeline | Focus Area | Key Deliverables |
|---|---|---|---|
| **Phase 1: Foundation** | Week 1 | Setup, Database & Auth | Nuxt.js 3 + Tailwind setup, MySQL migrations (`utf8mb4`), User/Admin RBAC auth, base UI shell |
| **Phase 2: Admin Template Engine** | Week 2 | Admin Template UI CRUD | Create/Edit/Preview/Soft-Delete templates, JSON `ui_config` builder, 3 starter templates |
| **Phase 3: Host Event & Guest CRUD** | Week 3 | Event Setup & Invitationer CRUD | Event creation, template picker, full Guest CRUD (Add/Search/Filter/Edit/Delete) |
| **Phase 4: Self-by-Self Sending** | Week 4 | Personalized Sharing & Tracking | Unique `?g=token` links, customizable greeting, Copy/Telegram/WhatsApp/QR actions, `Sent`/`Opened` tracking |
| **Phase 5: Public Card & RSVP** | Week 5 | Guest Experience & Mobile Polish | Animated personalized invitation cover, map/schedule/gallery, RSVP & wishes, Open Graph previews |
| **Phase 6: QA & Production Launch** | Week 6 | Testing, Optimization & Go-Live | Mobile browser QA (iOS/Android/Telegram), security checks, production deploy, user guide |

---

## 2. Detailed Sprint Backlog (Work Breakdown Structure)

### Sprint 1 (Week 1) — Core Foundation
- [ ] Configure Nuxt.js 3 (Vue 3 + Tailwind CSS + Pinia) frontend & XAMPP MySQL/API backend
- [ ] Run MySQL migrations (`users`, `templates`, `events`, `guests`, `rsvps`, `event_media`)
- [ ] Build User Registration / Login / Logout & Admin middleware
- [ ] Seed 1 Admin account + sample data

### Sprint 2 (Week 2) — Admin Template UI CRUD
- [ ] Build Admin Dashboard layout & KPI cards
- [ ] Implement Template List, Create, Edit, and Safe Soft-Delete
- [ ] Build Visual `ui_config` editor (color pickers, Khmer/English fonts, asset upload, section toggles)
- [ ] Build Split-Screen Live Mobile Preview for Admins
- [ ] Design 3 launch templates (*Khmer Royal Gold*, *Modern Minimal*, *Romantic Floral*)

### Sprint 3 (Week 3) — Host Event Builder & Guest CRUD
- [ ] Build Host Event Creation & Edit form (details, venue, Google Maps, photos)
- [ ] Build Template Gallery Picker with preview modal
- [ ] Implement Guest (Invitationer) CRUD (prefix, name, group, phone, max seats)
- [ ] Add live search, group filter, and status KPI bar (`Total`, `Sent`, `Opened`, `Attending`)

### Sprint 4 (Week 4) — Self-by-Self Sending Engine
- [ ] Auto-generate unique unguessable `invite_token` per guest
- [ ] Build customizable host invitation message template with placeholders
- [ ] Add per-guest 1-click actions: Copy Link/Message, Telegram Share, WhatsApp Share, Guest QR Code
- [ ] Implement auto `Mark as Sent` status update + manual toggle

### Sprint 5 (Week 5) — Public Personalized Invitation & RSVP
- [ ] Build dynamic Template Renderer reading `template.ui_config` + `event` + `guest`
- [ ] Add personalized animated envelope cover (*"សូមគោរពអញ្ជើញ [Guest Name]"*)
- [ ] Track `opened_at` & `open_count` on first guest view
- [ ] Build RSVP form (Attending / Declined, seat count, wishes wall)
- [ ] Configure Open Graph meta tags for crisp Telegram & Facebook link previews

### Sprint 6 (Week 6) — Testing & Deployment
- [ ] End-to-end testing of Admin, Host, and Guest flows
- [ ] Mobile QA on iOS Safari, Android Chrome, and Telegram in-app browser
- [ ] Performance audit (image compression, lazy loading, `< 2s` load time)
- [ ] Deploy to production server with SSL (HTTPS) and automated daily DB backups

---

## 3. Recommended Team & Effort Estimate

| Role | Allocation | Focus |
|---|---|---|
| **Full-Stack Developer** (1–2 devs) | 100% | Nuxt.js 3 Frontend UI, Backend API + MySQL, Admin Template Engine, Guest CRUD, SSR Public Renderer |
| **UI/UX Designer** (1 part-time) | 40% | Dashboard UX + designing the initial 3–5 Invitation UI Templates |
| **QA / Product Owner** (1 part-time) | 25% | Review slides/milestones, test Khmer typography & mobile sharing flows |

*(A solo full-stack developer can deliver the full MVP in **5–6 weeks**; a 2-person team can deliver in **3–4 weeks**.)*

---

## 4. Risks & Mitigation Plan

| Risk | Impact | Mitigation Strategy |
|---|---|---|
| **Deleting a template breaks live invitations** | High | Enforce Safe Soft-Delete: templates in use are archived (`is_active = false`), never hard-deleted. |
| **Khmer font clipping or ugly rendering on mobile** | High | Load Google Fonts `Noto Sans Khmer` + `Noto Serif Khmer`, set `line-height: 1.55`, and test on real iOS/Android devices. |
| **Hosts lose track of who they already sent to** | Medium | Auto-mark guest as `Sent` with timestamp when clicking Copy/Share, plus filter for `Not Sent` guests. |
| **Large guest lists (200+ names) slow to enter** | Medium | Add quick inline add-row UX in MVP, and CSV/Excel import in Phase 2. |
| **Unauthorized guest access or guessing URLs** | Medium | Use random 10-char `invite_token` per guest instead of sequential numeric IDs. |

---

## 5. Post-MVP Roadmap (Phase 2 & Beyond)

- **Bulk Guest Import (Excel / CSV)** & Export RSVP summary to Excel
- **KHQR / Digital Gift Envelope** integration for Cambodian weddings
- **Template Marketplace / Premium Tiers** (paid luxury templates & custom domains)
- **Automated Telegram Bot Notifications** when a guest opens or RSVPs
- **Guest Check-in QR Scanner** at the event entrance
