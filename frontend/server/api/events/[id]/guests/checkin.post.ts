import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

function extractToken(raw: string): string {
  const trimmed = raw.trim()
  try {
    const u = new URL(trimmed)
    const g = u.searchParams.get('g')
    if (g) return g.trim()
  } catch {
    // Not a full URL — treat as raw token
  }
  const match = trimmed.match(/[?&]g=([a-zA-Z0-9_-]+)/)
  return match ? match[1] : trimmed
}

export default defineEventHandler(async (event) => {
  const user = requireUser(event)
  const eventId = getRouterParam(event, 'id')
  const body = await readBody(event)
  const rawInput = String(body?.token || '').trim()

  if (!rawInput) {
    throw createError({ statusCode: 400, statusMessage: 'Guest token or QR link is required.' })
  }

  const db = readDb()
  const targetEvent = db.events.find(e => e.id === eventId)
  if (!targetEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && targetEvent.userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const token = extractToken(rawInput)
  const idx = db.guests.findIndex(g => g.eventId === eventId && g.inviteToken === token)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: `No guest found for token "${token}" in this event.` })
  }

  const alreadyCheckedIn = Boolean(db.guests[idx].checkedInAt)
  if (!alreadyCheckedIn) {
    const now = new Date().toISOString()
    db.guests[idx].checkedInAt = now
    db.guests[idx].updatedAt = now
    writeDb(db)
  }

  return { guest: db.guests[idx], alreadyCheckedIn }
})
