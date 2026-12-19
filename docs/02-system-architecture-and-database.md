# 02. System Architecture & Database Design — DG Invitation

## 1. Recommended Tech Stack (Nuxt.js Frontend + API Backend)

The frontend UI is built with **Nuxt.js 3 (Vue 3)** for reactive dashboards, real-time template previews, and Server-Side Rendering (SSR) so personalized invitation links render rich Open Graph previews on Telegram & Facebook.

| Layer | Selected Stack (Option A — Nuxt.js + Laravel API on XAMPP) | Alternative (Option B — Fullstack Nuxt.js) |
|---|---|---|
| **Frontend UI** | **Nuxt.js 3 (Vue 3 + Tailwind CSS + Pinia)** | **Nuxt.js 3 (Vue 3 + Tailwind CSS + Pinia)** |
| **Backend API** | **Laravel 11 REST API (PHP 8.2+)** via XAMPP | **Nuxt Nitro Server Routes (`/server/api/*`)** + Prisma/Drizzle |
| **Database** | **MySQL 8 / MariaDB** (`utf8mb4_unicode_ci` in XAMPP) | **MySQL 8 / MariaDB** (`utf8mb4_unicode_ci` in XAMPP) |
| **Auth** | Laravel Sanctum (Bearer Token / Cookie SPA Auth) | Nuxt Auth Utils / JWT HTTP-only Cookie |
| **Template Renderer** | Dynamic Vue 3 component registry + JSON `ui_config` CSS variables | Dynamic Vue 3 component registry + JSON `ui_config` CSS variables |
| **QR & Sharing** | `qrcode` / `vue-qrcode` + Telegram / WhatsApp / Clipboard intents | `qrcode` / `vue-qrcode` + Telegram / WhatsApp / Clipboard intents |

> **Why Nuxt.js (Vue 3) is ideal here:**
> - **SSR (`useHead` / `useSeoMeta`)** generates dynamic Open Graph preview cards for every `/i/{slug}?g={token}` invitation link shared on Telegram & Facebook.
> - **Vue 3 Reactivity** makes the **Admin Template UI Studio** (live mobile preview as colors/fonts/sections change) and **Host Guest CRUD + Self-by-Self Send** dashboard instant without page reloads.

---

## 2. High-Level System Architecture

```mermaid
flowchart TB
    Client["Mobile / Desktop Browser"]

    subgraph Frontend["Frontend UI — Nuxt.js 3 (Vue 3 + Tailwind CSS)"]
        NuxtPages["Nuxt Pages & Middleware\n(/admin/*, /dashboard/*, /i/[slug])"]
        AdminUI["Admin Template Studio\n(Live Mobile Preview + CRUD)"]
        HostUI["Host Guest CRUD &\nSelf-by-Self Send Dashboard"]
        VueRenderer["Vue 3 Template Renderer\n(SSR + JSON ui_config -> CSS Vars)"]
    end

    subgraph Backend["Backend REST API (Laravel 11 / Nuxt Nitro)"]
        AuthAPI["Auth & RBAC API\n(Admin / User)"]
        CoreAPI["REST Endpoints\n(Templates, Events, Guests, RSVPs)"]
    end

    subgraph Storage["Data & Media Layer (XAMPP MySQL)"]
        DB[(MySQL Database\nutf8mb4_unicode_ci)]
        Files["Storage / Uploads\n(Template Assets, Event Photos)"]
    end

    Client --> NuxtPages
    NuxtPages --> AdminUI
    NuxtPages --> HostUI
    NuxtPages --> VueRenderer
    AdminUI --> CoreAPI
    HostUI --> CoreAPI
    VueRenderer --> CoreAPI
    NuxtPages --> AuthAPI
    AuthAPI --> DB
    CoreAPI --> DB
    CoreAPI --> Files
```

---

## 3. Database Schema (ER Diagram & SQL)

```mermaid
erDiagram
    USERS ||--o{ EVENTS : creates
    TEMPLATES ||--o{ EVENTS : styles
    EVENTS ||--o{ GUESTS : invites
    GUESTS ||--o| RSVPS : submits
    EVENTS ||--o{ EVENT_MEDIA : contains

    USERS {
        bigint id PK
        string name
        string email UK
        string phone
        string password
        enum role "admin | user"
        timestamp created_at
    }

    TEMPLATES {
        bigint id PK
        string name
        string slug UK
        string category
        string thumbnail_path
        string layout_key
        json ui_config
        text custom_css
        boolean is_active
        timestamp deleted_at
    }

    EVENTS {
        bigint id PK
        bigint user_id FK
        bigint template_id FK
        string title
        string slug UK
        string event_type
        datetime event_date
        string venue_name
        string map_url
        json event_data
        text message_template
        enum status "draft | published"
    }

    GUESTS {
        bigint id PK
        bigint event_id FK
        string prefix
        string full_name
        string group_name
        string phone
        int max_pax
        string invite_token UK
        enum send_status "not_sent | sent"
        timestamp sent_at
        timestamp opened_at
        int open_count
    }

    RSVPS {
        bigint id PK
        bigint guest_id FK
        enum attendance "attending | declined"
        int guests_count
        text wish_message
        timestamp responded_at
    }

    EVENT_MEDIA {
        bigint id PK
        bigint event_id FK
        string file_path
        enum media_type "cover | gallery | khqr | audio"
        int sort_order
    }
```

### Core SQL Table Definitions (`utf8mb4` for Khmer & Emoji Support)

```sql
CREATE DATABASE IF NOT EXISTS dg_invitation
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dg_invitation;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    category VARCHAR(60) NOT NULL DEFAULT 'wedding',
    thumbnail_path VARCHAR(255) NULL,
    layout_key VARCHAR(60) NOT NULL DEFAULT 'classic-envelope',
    ui_config JSON NOT NULL,
    custom_css TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    template_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    event_type VARCHAR(50) NOT NULL DEFAULT 'wedding',
    event_date DATETIME NOT NULL,
    venue_name VARCHAR(255) NOT NULL,
    map_url VARCHAR(500) NULL,
    event_data JSON NULL,
    message_template TEXT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE RESTRICT
);

CREATE TABLE guests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT UNSIGNED NOT NULL,
    prefix VARCHAR(50) NULL,
    full_name VARCHAR(150) NOT NULL,
    group_name VARCHAR(60) NULL DEFAULT 'General',
    phone VARCHAR(30) NULL,
    max_pax TINYINT UNSIGNED NOT NULL DEFAULT 1,
    invite_token VARCHAR(32) NOT NULL UNIQUE,
    send_status ENUM('not_sent', 'sent') NOT NULL DEFAULT 'not_sent',
    sent_at TIMESTAMP NULL,
    opened_at TIMESTAMP NULL,
    open_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    INDEX idx_event_status (event_id, send_status)
);

CREATE TABLE rsvps (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    guest_id BIGINT UNSIGNED NOT NULL UNIQUE,
    attendance ENUM('attending', 'declined') NOT NULL,
    guests_count TINYINT UNSIGNED NOT NULL DEFAULT 1,
    wish_message TEXT NULL,
    responded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE CASCADE
);
```

---

## 4. How the Admin Template UI Engine Works

Instead of hardcoding each template, each `templates` row pairs a **base layout** (`layout_key`, e.g., `classic-envelope`, `royal-khmer`, `modern-minimal`) with a **JSON `ui_config`** edited through the Admin CRUD form:

```json
{
  "colors": {
    "background": "#FAF6F0",
    "surface": "#FFFFFF",
    "primary": "#B8860B",
    "accent": "#7C2D12",
    "text": "#1C1917"
  },
  "fonts": {
    "heading": "Noto Serif Khmer",
    "body": "Noto Sans Khmer"
  },
  "assets": {
    "cover_bg": "/uploads/templates/gold-silk-bg.jpg",
    "ornament_top": "/uploads/templates/kbach-top.png"
  },
  "sections": {
    "envelope_intro": true,
    "countdown": true,
    "schedule": true,
    "google_map": true,
    "gallery": true,
    "rsvp": true,
    "khqr_gift": false
  },
  "animation": "fade-up"
}
```

When a guest opens `/i/sokha-dara?g=a8f3k2p9`, the renderer injects `ui_config` as CSS variables (`--color-primary`, `--font-heading`, etc.) into the chosen layout and populates the guest's personalized name (`prefix + full_name`).

---

## 5. Route & API Map

### Authentication
| Method | Route | Description |
|---|---|---|
| `GET/POST` | `/register`, `/login`, `/logout` | User registration, login, and session logout |

### User / Host Dashboard (`/dashboard`)
| Method | Route | Description |
|---|---|---|
| `GET` | `/dashboard` | Host overview (events, guest stats, recent RSVPs) |
| `GET/POST` | `/dashboard/events` | List & create events |
| `GET/PUT/DELETE` | `/dashboard/events/{id}` | Edit event details, switch template, delete event |
| `GET/POST` | `/dashboard/events/{id}/guests` | List/filter guests & **Create** guest |
| `PUT/DELETE` | `/dashboard/events/{id}/guests/{guestId}` | **Update** or **Delete** guest |
| `POST` | `/dashboard/events/{id}/guests/{guestId}/mark-sent` | Mark guest as `sent` (self-by-self tracking) |

### Admin Panel (`/admin`)
| Method | Route | Description |
|---|---|---|
| `GET` | `/admin` | Platform KPIs (users, events, guests, active templates) |
| `GET/POST` | `/admin/templates` | List templates & **Create** new UI template |
| `GET` | `/admin/templates/{id}/preview` | Live preview template with sample data |
| `PUT/DELETE` | `/admin/templates/{id}` | **Update** template UI config or **Soft-Delete** template |
| `GET` | `/admin/users` | View/manage registered users |

### Public Personalized Invitation
| Method | Route | Description |
|---|---|---|
| `GET` | `/i/{eventSlug}` | Generic event invitation (or personalized via `?g={invite_token}`) |
| `POST` | `/i/{eventSlug}/rsvp` | Submit guest RSVP + congratulatory wish |
