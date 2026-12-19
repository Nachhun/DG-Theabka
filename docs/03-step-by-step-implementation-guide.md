# 03. Step-by-Step Implementation Guide — DG Invitation

Follow these 8 structured steps to build **DG Invitation** (`d:\Xammp\htdocs\DG.theabka`) from scratch to production.

---

## Step 1: Environment & Project Setup (Nuxt.js Frontend + XAMPP MySQL/API)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel and create the `dg_invitation` database (`utf8mb4_unicode_ci`).
2. Structure `d:\Xammp\htdocs\DG.theabka` cleanly into `frontend/` (Nuxt.js 3) and `backend/` (Laravel 11 API — or use Nuxt's built-in `server/api/` if running pure fullstack Nuxt):
   ```powershell
   # Create Nuxt.js 3 Frontend UI
   npx nuxi@latest init frontend
   cd frontend
   npm install
   npm install -D @nuxtjs/tailwindcss
   npm install @pinia/nuxt qrcode
   ```
3. Configure `frontend/nuxt.config.ts`:
   - Enable `@nuxtjs/tailwindcss` and `@pinia/nuxt`
   - Load Google Fonts `Plus Jakarta Sans` + `Noto Sans Khmer` in `app.head`
   - Set `runtimeConfig.public.apiBase` pointing to your local backend API (`http://localhost/DG.theabka/backend/public/api`)
4. *(If using Laravel API)* Initialize `backend/` with Laravel 11 + Sanctum and configure `.env` for your local MySQL `dg_invitation` database.

---

## Step 2: Database Migrations & Seeders
1. Create migrations matching `docs/02-system-architecture-and-database.md`:
   - Add `role` (`admin` / `user`) and `phone` columns to `users`.
   - Create `templates`, `events`, `guests`, `rsvps`, and `event_media` tables.
2. Run migrations:
   ```powershell
   php artisan migrate
   ```
3. Build a `DatabaseSeeder` that creates:
   - 1 default **Admin account** (`admin@dginvitation.local`)
   - 3 starter **Invitation UI Templates** (*Khmer Royal Gold*, *Modern Minimal White*, *Romantic Floral*) so users can test immediately.

---

## Step 3: Role-Based Authentication & Nuxt Route Middleware
1. Create a Pinia auth store (`stores/auth.ts`) managing login, registration, logout, and the current user's `role` (`admin` vs `user`).
2. Add Nuxt route middleware (`middleware/auth.ts` and `middleware/admin.ts`):
   - `/admin/*` -> requires authenticated `admin` role
   - `/dashboard/*` -> requires authenticated `user` or `admin`
   - `/i/[slug].vue` -> public SSR route (no login required)
3. Enforce matching RBAC checks on every backend API endpoint.

---

## Step 4: Admin Panel — Template UI CRUD (`pages/admin/templates/`)
1. Build the Admin Template API (`GET/POST/PUT/DELETE /api/admin/templates`).
2. Build Nuxt pages & Vue 3 components:
   - `pages/admin/templates/index.vue` — Template grid with usage count, status toggle, and Safe Soft-Delete.
   - `pages/admin/templates/[id].vue` & `create.vue` — **Split-Screen Template Studio**:
     - Left panel: Reactive Vue form for Name, Category, Base Layout (`classic-envelope`, `royal-khmer`, `modern-minimal`), Color pickers (`ui_config.colors`), Khmer/English Font selectors, Ornament uploads, Section toggles, and optional Custom CSS.
     - Right panel: `<InvitationPreview :config="form.ui_config" />` — live 390px mobile preview updating instantly via Vue reactivity as the admin edits.
3. Implement **Safe Delete**: If `events_count > 0`, archive (`is_active = false`, `deleted_at`) instead of hard-deleting.

---

## Step 5: User Dashboard — Event Setup & Template Picker
1. Build `Host\EventController`:
   - Users create an event (Title, Date/Time, Venue, Google Maps URL, Host/Couple Names, Schedule items, Greeting text, Photos).
   - Auto-generate a unique URL slug (`Str::slug($title) . '-' . Str::random(4)`).
2. Build the **Template Gallery Picker**:
   - Display all active templates (`is_active = true`) with category filter and live preview modal.
   - Clicking **Use This Template** saves `template_id` to the user's event.

---

## Step 6: Guest (Invitationer) CRUD Engine
1. Build `Host\GuestController` scoped strictly to the logged-in user's event (`abort_if($event->user_id !== auth()->id(), 403)`).
2. Implement full CRUD:
   - **Create**: Modal or inline quick-add form (`prefix`, `full_name`, `group_name`, `phone`, `max_pax`). Auto-generate `invite_token = Str::random(10)`.
   - **Read**: Paginated/searchable table with Group & Status filters (`Not Sent`, `Sent`, `Opened`, `Attending`, `Declined`) and KPI counters at the top.
   - **Update**: Inline edit modal to correct names, titles, or seat counts.
   - **Delete**: Confirmation modal before deleting.
3. *(Optional Enhancement)* Add **CSV / Excel Bulk Import** for hosts with 100+ guests.

---

## Step 7: Self-by-Self Personalized Sending Module
1. On the Guest List page, provide a customizable **Invitation Message Box** with placeholders (`{prefix}`, `{name}`, `{event_title}`, `{invite_url}`).
2. For every guest row, render 1-click action buttons:
   - **Copy Personalized Message & Link** (Clipboard API + toast notification)
   - **Telegram Share** (`https://t.me/share/url?url={encodedUrl}&text={encodedMsg}`)
   - **WhatsApp / Messenger Share**
   - **QR Code Modal** (using `qrcode.js` with Download PNG button)
   - **Mark as Sent Toggle**: Automatically fires `POST /dashboard/events/{id}/guests/{guestId}/mark-sent` when the host clicks Copy or Share, updating the badge from `Not Sent` -> `Sent` with timestamp.

---

## Step 8: Public Personalized Invitation Page (`pages/i/[slug].vue`), RSVP & Launch Checks
1. Build `pages/i/[slug].vue` using Nuxt SSR (`useAsyncData`):
   - Fetch the `Event`, its `Template` (`ui_config`), and the personalized `Guest` via `?g={token}` query param (backend records `opened_at` & increments `open_count`).
   - Dynamically render the matching Vue layout component (`<component :is="layoutMap[template.layout_key]" />`) with CSS variables from `ui_config` and display the personalized cover: *"សូមគោរពអញ្ជើញ / Cordially Inviting: {prefix} {full_name}"*.
2. Use Nuxt `useSeoMeta()` to inject **Open Graph Meta Tags** (`ogTitle`, `ogDescription`, `ogImage`) on the server so Telegram and Facebook display a rich invitation preview card when the host sends the link.
3. Build the interactive **RSVP Form** (`POST /api/i/{slug}/rsvp`) to save attendance, guest count, and congratulatory wishes.
4. **QA Checklist before Launch**:
   - Test Admin Template CRUD (create, live Vue preview, edit, archive used template).
   - Test User Join -> Event Creation -> Guest CRUD -> Self-by-Self Send -> Guest Open -> RSVP loop on mobile (`390px`) and desktop.
   - Verify Khmer typography rendering across iOS Safari, Android Chrome, and Telegram in-app browser.
