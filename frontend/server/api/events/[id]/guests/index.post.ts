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

  const fullName = String(body?.fullName || '').trim()
  if (!fullName) {
    throw createError({ statusCode: 400, statusMessage: 'Guest name is required.' })
  }

  let inviteToken = generateToken()
  while (db.guests.some(g => g.eventId === targetEvent.id && g.inviteToken === inviteToken)) {
    inviteToken = generateToken()
  }

  const now = new Date().toISOString()
  const guest: Guest = {
    id: generateId('gst_'),
    eventId: targetEvent.id,
    prefix: String(body?.prefix || 'លោក / លោកស្រី').trim(),
    fullName,
    groupName: String(body?.groupName || 'General').trim() || 'General',
    phone: String(body?.phone || '').trim(),
    maxPax: parsePositiveInt(body?.maxPax, 1, 1, 50),
    inviteToken,
    sendStatus: 'not_sent',
    sentAt: null,
    openedAt: null,
    openCount: 0,
    rsvp: null,
    createdAt: now,
    updatedAt: now
  }

  db.guests.unshift(guest)
  writeDb(db)
  return { guest }
})
