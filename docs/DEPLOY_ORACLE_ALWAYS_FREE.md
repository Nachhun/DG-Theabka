# Deploy DG.Theabka for \$0 on Oracle Cloud Always Free (Docker + Caddy)

This guide walks a beginner through deploying the **entire DG.Theabka stack** — Nuxt 3 frontend + Laravel 12 API + MySQL 8 + Caddy with automatic HTTPS — on a single **Oracle Cloud Always Free ARM VM** at **\$0 forever**.

> **Note on the card:** Oracle requires a credit/debit card when you sign up, but **only for identity verification**. Always Free resources are never charged. If you stay within the Always Free limits described below, you will not be billed.

---

## What you get

- One VM running everything:
  - `web` (Caddy) — HTTPS in front of the whole site; serves `/uploads/*` and `/templates/*` directly from a shared volume
  - `frontend` (Nuxt/Nitro on port 3000) — proxies `/api/*` to Laravel
  - `backend` (Laravel on port 8000, runs migrations on boot)
  - `db` (MySQL 8, private to the VM — no public port)
- Automatic HTTPS via Let's Encrypt (Caddy gets the certificate for you)
- No domain purchase needed for the free HTTPS test (see `.sslip.io` below)
- Everything is reproducible from the 4 files in the repo:
  `docker-compose.prod.yml`, `Caddyfile`, `.env.production.example`, `docs/DEPLOY_ORACLE_ALWAYS_FREE.md`

---

## Step 1 — Create an Oracle Cloud account

1. Go to <https://www.oracle.com/cloud/free/> and click **Start for free**.
2. Fill in your details and add a credit/debit card (verification only).
3. **Home region: choose Singapore** (lowest latency to Cambodia). This cannot be changed later.

---

## Step 2 — Create the Compute instance

1. In the Oracle Cloud console, open **Menu → Compute → Instances → Create instance**.
2. **Image:** Ubuntu 24.04 (aarch64 / ARM).
3. **Shape:** `VM.Standard.A1.Flex` (Ampere ARM) — set **2 OCPU / 12 GB RAM** (the Always Free A1 cap after June 2026). If you see "out of capacity", try another availability domain, or use 1 OCPU / 6 GB and resize later.
4. **Boot volume:** leave the default (50 GB) — within the 200 GB Always Free storage allowance.
5. **Add SSH keys:**
   - If you don't have a key yet, generate one on your computer:
     ```bash
     ssh-keygen -t ed25519 -C "dg-theabka" -f ~/.ssh/dg-theabka
     ```
   - Paste the contents of `~/.ssh/dg-theabka.pub` (or your saved public key) into the **Add SSH keys** box.
6. Click **Create**. Wait for the instance to show **Running**, then copy its **Public IP address**.

---

## Step 3 — Open ports 80 and 443 (two layers)

Oracle uses **two** firewalls; you must open both.

### 3a. VCN Security List (cloud firewall)

1. Go to **Networking → Virtual Cloud Networks → your VCN → Security Lists → Default Security List**.
2. Add **Ingress Rules**:
   - Source `0.0.0.0/0`, IP Protocol TCP, Destination Port `80`
   - Source `0.0.0.0/0`, IP Protocol TCP, Destination Port `443`
3. Keep port `22` (SSH), but ideally restrict its source to your own IP.

### 3b. Ubuntu host firewall (iptables)

SSH into the VM (see Step 4) and run:

```bash
sudo iptables -I INPUT -p tcp --dport 80 -j ACCEPT
sudo iptables -I INPUT -p tcp --dport 443 -j ACCEPT
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y iptables-persistent
sudo netfilter-persistent save
```

> **Cloud Shell alternative:** you can run these same commands from the Oracle console's **Cloud Shell** (it is already connected to your tenancy) if you haven't SSH'd in yet.

---

## Step 4 — SSH in and install Docker

1. Connect to the VM (replace the key path and IP):
   ```bash
   ssh -i ~/.ssh/dg-theabka ubuntu@PUBLIC_IP
   ```
2. Install Docker Engine + Compose plugin:
   ```bash
   curl -fsSL https://get.docker.com | sudo sh
   sudo usermod -aG docker ubuntu
   ```
3. Log out and back in (so the group change applies), then verify:
   ```bash
   exit
   ssh -i ~/.ssh/dg-theabka ubuntu@PUBLIC_IP
   docker compose version
   ```
4. If you haven't done Step 3b yet, run the iptables commands now.

---

## Step 5 — Clone the repository

```bash
git clone https://github.com/Nachhun/DG-Theabka.git
cd DG-Theabka
```

---

## Step 6 — Configure `.env`

1. Copy the example:
   ```bash
   cp .env.production.example .env
   ```
2. Generate an application key:
   ```bash
   openssl rand -base64 32
   ```
   Put the output into `APP_KEY=base64:<output>` (keep the `base64:` prefix).
3. Pick your free hostname. **sslip.io** gives a free hostname that resolves to your VM IP — no domain needed:
   - Replace the dots in your Public IP with dashes, e.g. `152.67.10.20` → `SITE_ADDRESS=152.67.10.20.sslip.io`
   - Caddy will automatically request a Let's Encrypt certificate for it.
   - Set `APP_URL=https://152.67.10.20.sslip.io` and `FRONTEND_URL=https://152.67.10.20.sslip.io`.
4. Set strong `DB_PASSWORD` and `DB_ROOT_PASSWORD`.
5. Set `SEED_ADMIN_EMAIL` and a strong `SEED_ADMIN_PASSWORD`.
6. For the **first boot only**, set `RUN_SEEDERS=true`; keep `SEED_DEMO_DATA=false`.

Edit the file with `nano .env` (save with `Ctrl+O`, exit with `Ctrl+X`).

---

## Step 7 — First boot

1. Build and start everything (first build takes ~5–10 minutes on ARM):
   ```bash
   docker compose -f docker-compose.prod.yml up -d --build
   ```
2. Watch the backend until it says it is starting:
   ```bash
   docker compose -f docker-compose.prod.yml logs -f backend
   ```
   Press `Ctrl+C` to stop following logs.
3. Verify the API and database connection:
   ```bash
   curl -fsS https://<SITE_ADDRESS>/api/health
   ```
   Expected to include `"connected":true`.
4. Turn off seeding so future restarts do not re-run seeders:
   - Edit `.env` and set `RUN_SEEDERS=false`
   - Apply the change:
     ```bash
     docker compose -f docker-compose.prod.yml up -d
     ```

---

## Step 8 — Log in and connect Google / Telegram / KHQR

1. Open `https://<SITE_ADDRESS>/admin/login` and log in with the `SEED_ADMIN_EMAIL` / `SEED_ADMIN_PASSWORD` you set.
2. Go to **Admin → Settings** and fill in:
   - Google Client ID
   - Telegram bot username + bot token
   - Merchant KHQR bank / account name / account number / Telegram
3. **Google Sign-In:** in <https://console.cloud.google.com/> → **APIs & Services → Credentials → OAuth client ID (Web application)** → add `https://<SITE_ADDRESS>` to **Authorized JavaScript origins**.
4. **Telegram Login:** open **BotFather**, send `/setdomain <SITE_ADDRESS>` for your bot.
5. Optional: change your admin password from `/me → My Profile Settings`.

---

## Step 9 — (Optional, later) Use your own domain

When you have a domain:

1. Create an **A record** pointing to your VM's Public IP.
2. Update `.env`: `SITE_ADDRESS=your-domain.example`, `APP_URL=https://your-domain.example`, `FRONTEND_URL=https://your-domain.example`.
3. Apply:
   ```bash
   docker compose -f docker-compose.prod.yml up -d
   ```
   Caddy picks up the new hostname and obtains a fresh certificate.
4. Update the Google OAuth **Authorized JavaScript origins** and the BotFather `/setdomain` to the new domain.

---

## Step 10 — Day-to-day operations

Run these from the `DG-Theabka` folder on the VM.

- **Update to the latest code:**
  ```bash
  git pull
  docker compose -f docker-compose.prod.yml up -d --build
  ```
- **View logs:**
  ```bash
  docker compose -f docker-compose.prod.yml logs -f
  ```
- **Restart everything:**
  ```bash
  docker compose -f docker-compose.prod.yml restart
  ```
- **Back up the database:**
  ```bash
  docker compose -f docker-compose.prod.yml exec -T db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' > backup-$(date +%F).sql
  ```
  > Note: The **Admin → Users → Download DB Backup (.json)** button is now redacted for secrets; use the `mysqldump` command above for a full backup.

---

## Important notes & limits

- **Oracle may reclaim idle Always Free A1 instances.** Oracle's policy for Ampere A1 free instances: if over a 7-day period the **95th-percentile CPU is under 20%**, **network is under 20%**, and **memory is under 20%**, the instance may be reclaimed. This is a real, documented Oracle policy — mitigate it with light, legitimate activity:
  - A cron job that hits `/api/health` every 5 minutes, plus a tiny CPU task:
    ```bash
    crontab -e
    ```
    Add these lines:
    ```cron
    */5 * * * * curl -fsS https://<SITE_ADDRESS>/api/health >/dev/null 2>&1
    */5 * * * * cd ~/DG-Theabka && docker compose -f docker-compose.prod.yml exec -T backend php -r 'for($i=0;$i<2000000;$i++){$x=$i*2;}' >/dev/null 2>&1
    ```
  - Real customer traffic also counts toward activity.
- **One VM only.** The free tier is a single instance; the database lives on the same VM. **Back up the database regularly** (see Step 10).
- **Uploads live in the Docker volume `public_runtime`** — not inside the repo. Back up volumes if you need to preserve uploaded photos/templates.
- **Upload limits:** photos max 15 MB, ZIP max 25 MB (PHP limits set to 32M/40M in the production image).
- **ARM builds are slow** — the first build can take 5–10 minutes. Be patient.
- **"Out of capacity"** when creating the instance: try another availability domain or a smaller shape (1 OCPU / 6 GB), or retry at a different time.

---

## Troubleshooting

| Symptom | Likely cause | Fix |
|---|---|---|
| Site not loading / connection timeout | Ports closed in VCN Security List or Ubuntu iptables | Re-check Step 3 (both cloud Security List and `iptables` rules) |
| Certificate error / HTTPS not working | DNS does not point to the VM IP, or ports 80/443 not open | Confirm `SITE_ADDRESS` resolves to the Public IP and both ports are open; wait for Caddy to finish issuing the cert |
| `502 Bad Gateway` | Frontend or backend container not ready / crashed | `docker compose -f docker-compose.prod.yml logs frontend backend` |
| Telegram / Google login errors | Domain/origin mismatch | Check Google Authorized JavaScript origins and BotFather `/setdomain` match `https://<SITE_ADDRESS>` exactly |
| Upload fails with 413 or 504 | File too large or backend timeout | Check backend logs; keep photos ≤ 15 MB and ZIP ≤ 25 MB |
| Instance creation fails with "out of capacity" | A1 capacity unavailable in that availability domain | Try another availability domain, 1 OCPU / 6 GB, or retry later |
