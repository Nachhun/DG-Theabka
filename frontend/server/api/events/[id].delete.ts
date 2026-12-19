import { createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const user = requireUser(event)
  const id = getRouterParam(event, 'id')
  const db = readDb()

  const idx = db.events.findIndex(e => e.id === id)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && db.events[idx].userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  db.events.splice(idx, 1)
  db.guests = db.guests.filter(g => g.eventId !== id)
  writeDb(db)
  return { deleted: true }
})
