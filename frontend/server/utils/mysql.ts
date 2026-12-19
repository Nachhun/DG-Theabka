import mysql from 'mysql2/promise'
import type { DatabaseSchema } from './db'

const DB_CONFIG = {
  host: process.env.DB_HOST || '127.0.0.1',
  port: Number(process.env.DB_PORT || 3306),
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || '',
  database: process.env.DB_NAME || 'dg_invitation'
}

let pool: mysql.Pool | null = null
let mysqlReady = false
let lastError: string | null = null

export async function initMySql(): Promise<boolean> {
  try {
    // 1. Ensure database exists
    const bootstrapConn = await mysql.createConnection({
      host: DB_CONFIG.host,
      port: DB_CONFIG.port,
      user: DB_CONFIG.user,
      password: DB_CONFIG.password
    })
    await bootstrapConn.query(
      `CREATE DATABASE IF NOT EXISTS \`${DB_CONFIG.database}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`
    )
    await bootstrapConn.end()

    // 2. Create connection pool
    pool = mysql.createPool({
      ...DB_CONFIG,
      waitForConnections: true,
      connectionLimit: 10,
      charset: 'utf8mb4'
    })

    // 3. Ensure all 5 tables exist
    await pool.query(`
      CREATE TABLE IF NOT EXISTS users (
        id VARCHAR(40) PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        phone VARCHAR(30) NULL,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
        created_at VARCHAR(40) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    `)

    await pool.query(`
      CREATE TABLE IF NOT EXISTS templates (
        id VARCHAR(40) PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        slug VARCHAR(120) NOT NULL UNIQUE,
        category VARCHAR(60) NOT NULL DEFAULT 'Wedding',
        layout_key VARCHAR(60) NOT NULL DEFAULT 'khmer-royal',
        description TEXT NULL,
        ui_config JSON NOT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        deleted_at VARCHAR(40) NULL,
        created_at VARCHAR(40) NOT NULL,
        updated_at VARCHAR(40) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    `)

    await pool.query(`
      CREATE TABLE IF NOT EXISTS events (
        id VARCHAR(40) PRIMARY KEY,
        user_id VARCHAR(40) NOT NULL,
        template_id VARCHAR(40) NOT NULL,
        title VARCHAR(200) NOT NULL,
        slug VARCHAR(150) NOT NULL UNIQUE,
        event_type VARCHAR(50) NOT NULL DEFAULT 'Wedding',
        host_line VARCHAR(150) NOT NULL,
        event_date VARCHAR(40) NOT NULL,
        venue_name VARCHAR(255) NOT NULL,
        venue_address VARCHAR(255) NULL,
        map_url VARCHAR(500) NULL,
        greeting_text TEXT NULL,
        message_template TEXT NULL,
        schedule_json JSON NULL,
        khqr_gift_json JSON NULL,
        gallery_json JSON NULL,
        bg_music_url VARCHAR(500) NULL,
        status ENUM('draft', 'published') NOT NULL DEFAULT 'published',
        created_at VARCHAR(40) NOT NULL,
        updated_at VARCHAR(40) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    `)

    await pool.query(`
      CREATE TABLE IF NOT EXISTS guests (
        id VARCHAR(40) PRIMARY KEY,
        event_id VARCHAR(40) NOT NULL,
        prefix VARCHAR(60) NULL,
        full_name VARCHAR(150) NOT NULL,
        group_name VARCHAR(60) NOT NULL DEFAULT 'General',
        phone VARCHAR(30) NULL,
        max_pax INT NOT NULL DEFAULT 1,
        invite_token VARCHAR(32) NOT NULL UNIQUE,
        send_status ENUM('not_sent', 'sent') NOT NULL DEFAULT 'not_sent',
        sent_at VARCHAR(40) NULL,
        opened_at VARCHAR(40) NULL,
        open_count INT NOT NULL DEFAULT 0,
        checked_in_at VARCHAR(40) NULL,
        created_at VARCHAR(40) NOT NULL,
        updated_at VARCHAR(40) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    `)

    await pool.query(`
      CREATE TABLE IF NOT EXISTS rsvps (
        guest_id VARCHAR(40) PRIMARY KEY,
        attendance ENUM('attending', 'declined') NOT NULL,
        guests_count INT NOT NULL DEFAULT 1,
        wish_message TEXT NULL,
        responded_at VARCHAR(40) NOT NULL
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    `)

    mysqlReady = true
    lastError = null
    return true
  } catch (err: any) {
    mysqlReady = false
    lastError = err?.message || 'MySQL connection failed'
    return false
  }
}

export async function syncSnapshotToMySql(data: DatabaseSchema): Promise<void> {
  if (!mysqlReady || !pool) return
  const conn = await pool.getConnection()
  try {
    await conn.beginTransaction()

    // Sync users
    for (const u of data.users) {
      await conn.query(
        `INSERT INTO users (id, name, email, phone, password_hash, role, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), phone=VALUES(phone), password_hash=VALUES(password_hash), role=VALUES(role)`,
        [u.id, u.name, u.email, u.phone || null, u.passwordHash, u.role, u.createdAt]
      )
    }
    if (data.users.length) {
      await conn.query(`DELETE FROM users WHERE id NOT IN (${data.users.map(() => '?').join(',')})`, data.users.map(u => u.id))
    }

    // Sync templates
    for (const t of data.templates) {
      await conn.query(
        `INSERT INTO templates (id, name, slug, category, layout_key, description, ui_config, is_active, deleted_at, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), layout_key=VALUES(layout_key), description=VALUES(description), ui_config=VALUES(ui_config), is_active=VALUES(is_active), deleted_at=VALUES(deleted_at), updated_at=VALUES(updated_at)`,
        [t.id, t.name, t.slug, t.category, t.layoutKey, t.description, JSON.stringify(t.uiConfig), t.isActive ? 1 : 0, t.deletedAt, t.createdAt, t.updatedAt]
      )
    }
    if (data.templates.length) {
      await conn.query(`DELETE FROM templates WHERE id NOT IN (${data.templates.map(() => '?').join(',')})`, data.templates.map(t => t.id))
    }

    // Sync events
    for (const e of data.events) {
      await conn.query(
        `INSERT INTO events (id, user_id, template_id, title, slug, event_type, host_line, event_date, venue_name, venue_address, map_url, greeting_text, message_template, schedule_json, khqr_gift_json, gallery_json, bg_music_url, status, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE template_id=VALUES(template_id), title=VALUES(title), event_type=VALUES(event_type), host_line=VALUES(host_line), event_date=VALUES(event_date), venue_name=VALUES(venue_name), venue_address=VALUES(venue_address), map_url=VALUES(map_url), greeting_text=VALUES(greeting_text), message_template=VALUES(message_template), schedule_json=VALUES(schedule_json), khqr_gift_json=VALUES(khqr_gift_json), gallery_json=VALUES(gallery_json), bg_music_url=VALUES(bg_music_url), status=VALUES(status), updated_at=VALUES(updated_at)`,
        [
          e.id, e.userId, e.templateId, e.title, e.slug, e.eventType, e.hostLine, e.eventDate,
          e.venueName, e.venueAddress || null, e.mapUrl || null, e.greetingText || null,
          e.messageTemplate || null, JSON.stringify(e.schedule || []),
          e.khqrGift ? JSON.stringify(e.khqrGift) : null,
          e.galleryImages ? JSON.stringify(e.galleryImages) : null,
          e.bgMusicUrl || null, e.status, e.createdAt, e.updatedAt
        ]
      )
    }
    if (data.events.length) {
      await conn.query(`DELETE FROM events WHERE id NOT IN (${data.events.map(() => '?').join(',')})`, data.events.map(e => e.id))
    } else {
      await conn.query('DELETE FROM events')
    }

    // Sync guests & rsvps
    for (const g of data.guests) {
      await conn.query(
        `INSERT INTO guests (id, event_id, prefix, full_name, group_name, phone, max_pax, invite_token, send_status, sent_at, opened_at, open_count, checked_in_at, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE prefix=VALUES(prefix), full_name=VALUES(full_name), group_name=VALUES(group_name), phone=VALUES(phone), max_pax=VALUES(max_pax), send_status=VALUES(send_status), sent_at=VALUES(sent_at), opened_at=VALUES(opened_at), open_count=VALUES(open_count), checked_in_at=VALUES(checked_in_at), updated_at=VALUES(updated_at)`,
        [
          g.id, g.eventId, g.prefix, g.fullName, g.groupName, g.phone || null, g.maxPax,
          g.inviteToken, g.sendStatus, g.sentAt, g.openedAt, g.openCount, g.checkedInAt || null,
          g.createdAt, g.updatedAt
        ]
      )
      if (g.rsvp) {
        await conn.query(
          `INSERT INTO rsvps (guest_id, attendance, guests_count, wish_message, responded_at)
           VALUES (?, ?, ?, ?, ?)
           ON DUPLICATE KEY UPDATE attendance=VALUES(attendance), guests_count=VALUES(guests_count), wish_message=VALUES(wish_message), responded_at=VALUES(responded_at)`,
          [g.id, g.rsvp.attendance, g.rsvp.guestsCount, g.rsvp.wishMessage || null, g.rsvp.respondedAt]
        )
      }
    }
    if (data.guests.length) {
      const guestIds = data.guests.map(g => g.id)
      const ph = guestIds.map(() => '?').join(',')
      await conn.query(`DELETE FROM guests WHERE id NOT IN (${ph})`, guestIds)
      await conn.query(`DELETE FROM rsvps WHERE guest_id NOT IN (${ph})`, guestIds)
    } else {
      await conn.query('DELETE FROM rsvps')
      await conn.query('DELETE FROM guests')
    }

    await conn.commit()
  } catch (err: any) {
    await conn.rollback()
    lastError = err?.message || 'MySQL sync error'
  } finally {
    conn.release()
  }
}

export async function loadSnapshotFromMySql(): Promise<DatabaseSchema | null> {
  if (!mysqlReady || !pool) return null
  try {
    const [uRows]: any = await pool.query('SELECT * FROM users')
    if (!Array.isArray(uRows) || uRows.length === 0) return null

    const [tRows]: any = await pool.query('SELECT * FROM templates')
    const [eRows]: any = await pool.query('SELECT * FROM events')
    const [gRows]: any = await pool.query('SELECT * FROM guests')
    const [rRows]: any = await pool.query('SELECT * FROM rsvps')

    const rsvpMap = new Map<string, any>()
    for (const r of rRows) {
      rsvpMap.set(r.guest_id, {
        attendance: r.attendance,
        guestsCount: Number(r.guests_count || 1),
        wishMessage: r.wish_message || '',
        respondedAt: r.responded_at
      })
    }

    const parseJson = (val: unknown, fallback: any) => {
      if (val === null || val === undefined) return fallback
      if (typeof val === 'object') return val
      try { return JSON.parse(String(val)) } catch { return fallback }
    }

    return {
      users: uRows.map((u: any) => ({
        id: u.id,
        name: u.name,
        email: u.email,
        phone: u.phone || '',
        role: u.role,
        passwordHash: u.password_hash,
        createdAt: u.created_at
      })),
      templates: tRows.map((t: any) => ({
        id: t.id,
        name: t.name,
        slug: t.slug,
        category: t.category,
        layoutKey: t.layout_key,
        description: t.description || '',
        uiConfig: parseJson(t.ui_config, {}),
        isActive: Boolean(t.is_active),
        deletedAt: t.deleted_at || null,
        createdAt: t.created_at,
        updatedAt: t.updated_at
      })),
      events: eRows.map((e: any) => ({
        id: e.id,
        userId: e.user_id,
        templateId: e.template_id,
        title: e.title,
        slug: e.slug,
        eventType: e.event_type,
        hostLine: e.host_line,
        eventDate: e.event_date,
        venueName: e.venue_name,
        venueAddress: e.venue_address || '',
        mapUrl: e.map_url || '',
        greetingText: e.greeting_text || '',
        messageTemplate: e.message_template || '',
        schedule: parseJson(e.schedule_json, []),
        khqrGift: parseJson(e.khqr_gift_json, undefined),
        galleryImages: parseJson(e.gallery_json, []),
        bgMusicUrl: e.bg_music_url || '',
        status: e.status,
        createdAt: e.created_at,
        updatedAt: e.updated_at
      })),
      guests: gRows.map((g: any) => ({
        id: g.id,
        eventId: g.event_id,
        prefix: g.prefix || '',
        fullName: g.full_name,
        groupName: g.group_name || 'General',
        phone: g.phone || '',
        maxPax: Number(g.max_pax || 1),
        inviteToken: g.invite_token,
        sendStatus: g.send_status,
        sentAt: g.sent_at || null,
        openedAt: g.opened_at || null,
        openCount: Number(g.open_count || 0),
        checkedInAt: g.checked_in_at || null,
        rsvp: rsvpMap.get(g.id) || null,
        createdAt: g.created_at,
        updatedAt: g.updated_at
      }))
    }
  } catch {
    return null
  }
}

export async function getMySqlStatus() {
  if (!mysqlReady || !pool) {
    return {
      connected: false,
      host: DB_CONFIG.host,
      port: DB_CONFIG.port,
      database: DB_CONFIG.database,
      error: lastError
    }
  }
  try {
    const [[uRow]]: any = await pool.query('SELECT COUNT(*) AS cnt FROM users')
    const [[tRow]]: any = await pool.query('SELECT COUNT(*) AS cnt FROM templates')
    const [[eRow]]: any = await pool.query('SELECT COUNT(*) AS cnt FROM events')
    const [[gRow]]: any = await pool.query('SELECT COUNT(*) AS cnt FROM guests')
    const [[rRow]]: any = await pool.query('SELECT COUNT(*) AS cnt FROM rsvps')
    return {
      connected: true,
      host: DB_CONFIG.host,
      port: DB_CONFIG.port,
      database: DB_CONFIG.database,
      tables: {
        users: Number(uRow?.cnt || 0),
        templates: Number(tRow?.cnt || 0),
        events: Number(eRow?.cnt || 0),
        guests: Number(gRow?.cnt || 0),
        rsvps: Number(rRow?.cnt || 0)
      }
    }
  } catch (err: any) {
    return {
      connected: false,
      host: DB_CONFIG.host,
      port: DB_CONFIG.port,
      database: DB_CONFIG.database,
      error: err?.message || 'Query failed'
    }
  }
}
