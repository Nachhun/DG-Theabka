# 01. Requirements & User Flows — DG Invitation

## 1. Project Overview

**DG Invitation** (`DG.theabka`) replaces traditional printed invitation cards with personalized, mobile-first digital invitations. Instead of sending one generic link to everyone, hosts can manage their guest list and send each guest a **personalized invitation displaying their exact name**, while administrators control and expand the library of **Invitation UI Templates** without touching code.

---

## 2. User Roles & Permissions

| Role | Access Area | Key Responsibilities |
|---|---|---|
| **Admin** | `/admin/*` | CRUD Invitation UI Templates (create, preview, edit, activate/deactivate, soft-delete); manage users & events; view platform analytics. |
| **User (Host / Event Owner)** | `/dashboard/*` | Register & log in; create/edit events; pick a UI template; CRUD guest/invitationer list; send personalized links self-by-self; track sent/opened/RSVP status. |
| **Guest (Invitee)** | `/i/{event-slug}?g={token}` | Open personalized invitation without login; view event info, schedule, map, gallery; submit RSVP & congratulatory wishes. |

---

## 3. Functional Requirements

### 3.1 User Authentication & Event Setup
- **Sign Up / Login / Logout**: Email or phone + password, session/JWT auth, password reset.
- **Create Event**:
  - Event Title (e.g., *Wedding of Sokha & Dara*)
  - Event Type (Wedding, Engagement, Birthday, Housewarming, Corporate)
  - Event Date, Time, Venue Name, Google Maps Link
  - Custom Slug (e.g., `sokha-dara-2026`)
  - Cover photo, gallery photos, optional background music, greeting message
  - **Template Selection**: Browse active templates created by Admin, preview with live event data, and apply with 1 click.

### 3.2 Guest (Invitationer) CRUD
Hosts can manage every invited person inside their Event Dashboard:
- **Create Guest**:
  - Prefix / Title (e.g., `លោក`, `លោកស្រី`, `កញ្ញា`, `Mr.`, `Ms.`, `Dr.`)
  - Full Name (e.g., `សុខ ដារ៉ា` or `John Doe`)
  - Group / Tag (`Family`, `Friends`, `Colleagues`, `VIP`)
  - Phone / Telegram username (optional)
  - Allowed Seats / Pax (default `1` or `2`)
  - Auto-generates a unique, unguessable `invite_token` (e.g., `a8f3k2p9`)
- **Read / List Guests**:
  - Search by name or phone
  - Filter by Group or Delivery Status (`All`, `Not Sent`, `Sent`, `Opened`, `Attending`, `Declined`)
  - Summary KPI bar: Total Guests, Sent Count, Opened Count, Attending Count
- **Update Guest**:
  - Fix typos in guest name, prefix, group, or seat count — the guest's existing URL immediately reflects the updated name.
- **Delete Guest**:
  - Remove a guest from the list with confirmation modal.

### 3.3 Self-by-Self Sending Workflow (One-by-One Personalized Sharing)
Each row in the Guest List provides direct **Self-by-Self** sending tools so the host can send invitations personally one by one:
1. **Personalized Message Template** (editable by host):
   > *"សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title} នៅថ្ងៃទី {event_date}។ សូមចុចមើលធៀបអញ្ជើញ៖ {invite_url}"*
2. **One-Click Send Actions per Guest**:
   - **Copy Link / Copy Message**: Copies the personalized greeting + unique URL to clipboard.
   - **Send via Telegram**: Opens Telegram share intent with prefilled personalized message & URL.
   - **Send via WhatsApp / Messenger / SMS**: Opens platform share link directly.
   - **Preview Guest Card**: Opens the exact personalized invitation as the guest will see it.
   - **QR Code**: Generates a downloadable QR code for that guest's link.
3. **Delivery Status Tracking**:
   - Clicking a share button prompts or automatically marks the guest as **`Sent`** with `sent_at` timestamp (host can also toggle `Sent / Not Sent` manually).
   - When the guest opens the link, the system automatically records **`Opened`** (`opened_at`, `open_count`).
   - When the guest submits RSVP, status updates to **`Attending`** or **`Declined`**.

### 3.4 Admin Template UI CRUD
Admins manage the visual templates available to all users:
- **Create Template**:
  - Template Name, Slug, Category (`Khmer Traditional`, `Luxury Gold`, `Modern Minimal`, `Floral`, `Birthday`)
  - Thumbnail image upload
  - Pricing tier (`Free` / `Premium`) & Status (`Draft` / `Published`)
  - **UI Configuration (`ui_config` JSON)** + **Template View / Layout**:
    - Color palette (`primary_color`, `secondary_color`, `bg_color`, `text_color`)
    - Typography (`heading_font`, `body_font` — supporting Khmer fonts like `Noto Sans Khmer` / `Moul` + English fonts)
    - Visual assets (`cover_bg`, `frame_overlay`, `envelope_style`)
    - Section toggles & ordering (`hero`, `couple_info`, `countdown`, `schedule`, `map`, `gallery`, `rsvp`, `khqr_gift`)
    - Optional custom CSS / HTML layout file reference
- **Read / Preview Template**:
  - Grid/table view of all templates showing active event usage count.
  - **Live Preview**: Renders the template with sample guest & event data in mobile (`390×844`) and desktop viewports.
- **Update Template**:
  - Edit colors, fonts, images, layout sections, status, or metadata in real time.
- **Delete Template**:
  - **Safe Delete Rule**: If `events_count == 0`, allow permanent delete; if events are already using the template, **soft-delete / archive** (`is_active = false`, `deleted_at`) so live invitations never break.

---

## 4. End-to-End User Journeys

```mermaid
flowchart LR
    subgraph Admin["1. Admin Portal"]
        A1[Login Admin] --> A2[Create/Edit UI Template]
        A2 --> A3[Preview & Publish Template]
    end

    subgraph Host["2. User / Host Portal"]
        U1[User Join / Register] --> U2[Create Event & Pick Template]
        U2 --> U3[CRUD Guest / Invitationer Names]
        U3 --> U4[Send Self-by-Self via Telegram / Copy / QR]
        U4 --> U5[Track Sent / Opened / RSVP]
    end

    subgraph Guest["3. Guest Experience"]
        G1[Open Unique Link ?g=token] --> G2[See Personalized Name & Animated Card]
        G2 --> G3[View Map, Schedule & Submit RSVP]
    end

    A3 --> U2
    U4 --> G1
    G3 --> U5
```

---

## 5. Non-Functional Requirements

- **Mobile-First Performance**: Public invitation pages must load in under 2 seconds on 4G mobile networks (90%+ of guests open links on smartphones).
- **Khmer & Bilingual Support**: Full UTF-8 (`utf8mb4`) database encoding and proper Khmer line-height (`1.5+`) so Khmer subscripts never clip.
- **Security**:
  - Role-based access control (`admin` vs `user`) enforced on every route.
  - Guests cannot edit or list other guests; each link uses an unguessable random token (`invite_token`).
  - CSRF protection, password hashing (`bcrypt`/`argon2`), and sanitized file uploads.
