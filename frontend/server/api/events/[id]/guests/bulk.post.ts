import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb, generateId, generateToken } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'
import { parsePositiveInt } from '~/server/utils/validation'
import type { Guest } from '~/types/invitation'

export default defineEventHandler(async (event) => {
  const user = requireUser(event)
  const eventId = getRouterParam(event, 'id')
  const body = await readBody(event)
  const db = readDb()

  const targetEvent = db.events.find(e => e.id === eventId)
  if (!targetEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && targetEvent.userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const rows = Array.isArray(body?.guests) ? body.guests : []
  if (!rows.length) {
    throw createError({ statusCode: 400, statusMessage: 'Please provide at least one guest row to import.' })
  }
  if (rows.length > 500) {
    throw createError({ statusCode: 400, statusMessage: 'Maximum 500 guests per bulk import.' })
  }

  const existingTokens = new Set(db.guests.map(g => g.inviteToken))
  const now = new Date().toISOString()
  const created: Guest[] = []

  for (const row of rows) {
    const fullName = String(row?.fullName || '').trim()
    if (!fullName) continue

    let token = generateToken()
    while (existingTokens.has(token)) {
      token = generateToken()
    }
    existingTokens.add(token)

    const guest: Guest = {
      id: generateId('gst_'),
      eventId: targetEvent.id,
      prefix: String(row?.prefix || 'លោក / លោកស្រី').trim(),
      fullName,
      groupName: String(row?.groupName || 'General').trim() || 'General',
      phone: String(row?.phone || '').trim(),
      maxPax: parsePositiveInt(row?.maxPax, 1, 1, 50),
      inviteToken: token,
      sendStatus: 'not_sent',
      sentAt: null,
      openedAt: null,
      openCount: 0,
      rsvp: null,
      createdAt: now,
      updatedAt: now
    }
    created.push(guest)
  }

  if (!created.length) {
    throw createError({ statusCode: 400, statusMessage: 'No valid guest names found in the import data.' })
  }

  db.guests = [...created, ...db.guests]
  writeDb(db)

  return { importedCount: created.length, guests: created }
})
