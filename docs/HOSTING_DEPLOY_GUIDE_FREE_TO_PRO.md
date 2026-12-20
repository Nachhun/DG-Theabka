# DG.Theabka — Hosting & Deployment Guide (\$0 Free Start → \$28/Year Business)

This guide shows how to launch **DG.Theabka** (Nuxt 3 Frontend + Laravel 12 API + MySQL + Wedding Photos + KHQR) live on the internet starting with **\$0 (no money needed)**, and how to upgrade seamlessly to a 24/7 commercial business server using your first 2 wedding sales.

> **Updated recommendation for the \$0 path:** the recommended option is now an **Oracle Cloud Always Free VM** running the full stack (Nuxt + Laravel + MySQL + Caddy HTTPS) — see [`docs/DEPLOY_ORACLE_ALWAYS_FREE.md`](./DEPLOY_ORACLE_ALWAYS_FREE.md).
> Note: Vercel Hobby is restricted to non-commercial personal use (do not use it for a paid invitation business); Aiven discontinued free MySQL (Nov 2026); Render free still works without a card but sleeps after 15 minutes idle.

---

## 1. System Architecture

```mermaid
flowchart LR
    Guest["Wedding Guest (Phone 4G)"] --> FE["Frontend: Nuxt 3<br/>(Vercel — $0 Free)"]
    FE -->|"/api/* Nitro Proxy"| BE["Backend: Laravel 12 API<br/>(Render / Oracle Free / VPS)"]
    BE --> DB["MySQL Database<br/>(TiDB Serverless / Aiven — $0 Free)"]
    BE --> Media["Wedding Photos<br/>(Cloudflare R2 — 10GB $0 Free)"]
```

---

## 2. Pre-Launch Security Checklist (Do This Before Going Live!)

1. **Change Default Passwords Immediately:**
   - Sign in as `admin@dg.com` (`admin123`) → go to `/me` → **My Profile Settings** → change to a strong 14+ character password.
   - Delete or change the password of the demo `user@dg.com` (`user123`) account.
2. **Never Commit `.env` to GitHub:**
   - Keep all secrets (`DB_PASSWORD`, `APP_KEY`, `BAKONG_API_TOKEN`) only inside your hosting dashboard's **Environment Variables**.
3. **Production Laravel Flags:**
   - Set `APP_ENV=production` and `APP_DEBUG=false`.
4. **Push Latest Code to GitHub:**
   ```bash
   cd d:\Xammp\htdocs\DG.theabka
   git push origin main
   ```

---

## 3. Phase 1: Launch Live for **\$0 (No Money Needed)**

### Step A — Create Free Cloud MySQL Database (5 Minutes, \$0)
1. Go to **[tidbcloud.com](https://tidbcloud.com/)** (Serverless Tier — 5 GB Free, no credit card required) or **[aiven.io](https://aiven.io/)** (Free MySQL).
2. Create a new cluster in **Singapore (`ap-southeast-1`)** for fastest speed in Cambodia.
3. Create database: `dg_invitation_laravel`.
4. Copy these 5 values:
   - `DB_HOST`
   - `DB_PORT` (usually `4000` on TiDB or `3306` on MySQL)
   - `DB_DATABASE` = `dg_invitation_laravel`
   - `DB_USERNAME`
   - `DB_PASSWORD`

### Step B — Deploy Laravel 12 Backend API (10 Minutes, \$0)
Pick **one** of these two \$0 options:

#### Option B1: Render.com (Easiest — Zero Credit Card Needed)
1. Go to **[render.com](https://render.com/)** → Sign in with GitHub → **New + → Web Service**.
2. Connect repo **`Nachhun/DG-Theabka`**.
3. Settings:
   - **Root Directory:** `backend`
   - **Runtime:** `Docker` (uses `backend/Dockerfile`) or PHP build
   - **Region:** `Singapore`
   - **Instance Type:** `Free ($0/month)`
4. Add **Environment Variables**:
   ```env
   APP_NAME="DG.Theabka"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:GENERATE_WITH_PHP_ARTISAN_KEY_GENERATE
   APP_URL=https://dg-theabka-api.onrender.com

   DB_CONNECTION=mysql
   DB_HOST=YOUR_TIDB_HOST
   DB_PORT=4000
   DB_DATABASE=dg_invitation_laravel
   DB_USERNAME=YOUR_DB_USER
   DB_PASSWORD=YOUR_DB_PASSWORD

   DG_MERCHANT_BANK="ABA Bank (KHQR)"
   DG_MERCHANT_ACCOUNT_NAME="OUK CHHUNNA"
   DG_MERCHANT_ACCOUNT_NUMBER="096 590 0986"
   DG_MERCHANT_TELEGRAM="https://t.me/+855965900986"
   ```
5. After first deploy, open Render **Shell** and run once:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```
6. Verify health: open `https://your-backend-url.onrender.com/api/health` → should show `"connected": true`.

> **Note on Render Free Tier:** Free services sleep after 15 minutes of inactivity (~25s wake-up on the first click). Use free **[UptimeRobot](https://uptimerobot.com/)** to ping `/api/health` every 10 minutes, or use **Option B2 (Oracle Cloud Always Free)** which never sleeps!

#### Option B2: Oracle Cloud Always Free (24/7 Never Sleeps — \$0 Forever)
- Create a free **Singapore** Ubuntu ARM instance (up to 4 vCPU, 24 GB RAM free forever).
- Install Docker + Docker Compose, clone your repo, and run:
  ```bash
  docker compose up -d --build
  ```

### Step C — Deploy Nuxt 3 Frontend on Vercel (5 Minutes, \$0 Forever)
1. Go to **[vercel.com](https://vercel.com/)** → Sign in with GitHub → **Add New Project** → select **`Nachhun/DG-Theabka`**.
2. Configure:
   - **Root Directory:** `frontend`
   - **Framework Preset:** `Nuxt.js` (auto-detected)
   - **Build Command:** `npm run build`
3. Add **Environment Variable**:
   ```env
   LARAVEL_API_URL=https://your-backend-url.onrender.com
   ```
4. Click **Deploy**! Within ~2 minutes your live site is online at:
   `https://dg-theabka.vercel.app` (with free automatic HTTPS!).

---

## 4. Option 0: Instant **\$0** Demo Directly From Your PC (Zero Sign-Up)

If you want to show a client on their phone **right now** before deploying to the cloud:
1. Start XAMPP MySQL + Laravel (`:8000`) + Nuxt (`:3000`).
2. Run Cloudflare Quick Tunnel in PowerShell:
   ```powershell
   cloudflared tunnel --url http://localhost:3000
   ```
3. Share the generated `https://xxxx.trycloudflare.com` link — works on any phone in Cambodia for **\$0** while your PC is on!

---

## 5. Phase 2: Upgrading to a Real Business Server (Under \$30 / Year)

Once you make your **first 2 VIP wedding sales (\$19 × 2 = \$38)**, upgrade with zero code changes:

| Upgrade Step | Provider | Cost / Year | Benefit |
| :--- | :--- | :--- | :--- |
| **1. Custom Domain** | Cloudflare Registrar (`dgtheabka.com`) | **\$10.44 / yr** | Professional brand URL + free DNS/SSL |
| **2. 24/7 Always-On VPS** | RackNerd / CloudCone Promo KVM VPS (1–2 GB RAM, 25 GB SSD) | **\$12 – \$18 / yr** | Never sleeps, fast 24/7 API + MySQL |
| **3. Frontend CDN** | Keep **Vercel Free** connected to `dgtheabka.com` | **\$0 / yr** | Instant load speed across Cambodia |
| **4. Photo Storage** | **Cloudflare R2** (10 GB Free) | **\$0 / yr** | ~30,000 wedding photos free + \$0 bandwidth |
| **TOTAL** | | **\$22.44 – \$28.44 / yr** | **Full 24/7 commercial platform!** |

### How to Migrate from Free → VPS (10 Minutes)
1. In your old Admin Panel (`/admin/users`), click **Download DB Backup (.json)** to save all users, templates, events, guests, RSVPs, orders, pricing plans, and merchant KHQR settings.
2. Point `api.dgtheabka.com` DNS record in Cloudflare to your new VPS IP.
3. Update `LARAVEL_API_URL=https://api.dgtheabka.com` in Vercel and redeploy.
4. Connect `dgtheabka.com` in Vercel → **Settings → Domains**.

---

## 6. Weekly Maintenance Routine (5 Minutes)
- Visit `/admin/users` → click **Download DB Backup (.json)** and save a copy to Google Drive.
- Visit `/admin/orders` → check **Pending Review** KHQR slips and click **Approve & Unlock**.
- Check **Admin Templates** (`/admin/templates`) to publish new seasonal wedding themes.
