import { createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const user = requireUser(event)
  const eventId = getRouterParam(event, 'id')
  const guestId = getRouterParam(event, 'guestId')
  const db = readDb()

  const targetEvent = db.events.find(e => e.id === eventId)
  if (!targetEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && targetEvent.userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const idx = db.guests.findIndex(g => g.id === guestId && g.eventId === eventId)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Guest not found.' })
  }

  db.guests.splice(idx, 1)
  writeDb(db)
  return { deleted: true }
})
