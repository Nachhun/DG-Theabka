import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { parsePositiveInt } from '~/server/utils/validation'

export default defineEventHandler(async (event) => {
  const slug = getRouterParam(event, 'slug')
  const body = await readBody(event)
  const token = String(body?.token || '').trim()
  const rawAttendance = body?.attendance
  const wishMessage = String(body?.wishMessage || '').trim()

  if (!token) {
    throw createError({ statusCode: 400, statusMessage: 'Personalized guest token is required.' })
  }
  if (rawAttendance !== 'attending' && rawAttendance !== 'declined') {
    throw createError({ statusCode: 400, statusMessage: 'Attendance must be "attending" or "declined".' })
  }

  const db = readDb()
  const foundEvent = db.events.find(e => e.slug === slug)
  if (!foundEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Invitation not found.' })
  }

  const idx = db.guests.findIndex(g => g.eventId === foundEvent.id && g.inviteToken === token)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Personalized guest link is required to submit RSVP.' })
  }

  const guest = db.guests[idx]
  const guestsCount = rawAttendance === 'declined'
    ? 0
    : parsePositiveInt(body?.guestsCount, 1, 1, Math.max(1, guest.maxPax))
  const now = new Date().toISOString()

  db.guests[idx].rsvp = {
    attendance: rawAttendance,
    guestsCount,
    wishMessage,
    respondedAt: now
  }
  db.guests[idx].updatedAt = now
  writeDb(db)

  return { guest: db.guests[idx] }
})
