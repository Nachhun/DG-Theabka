import { createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const admin = requireAdmin(event)
  const id = getRouterParam(event, 'id')

  if (id === admin.id) {
    throw createError({ statusCode: 400, statusMessage: 'You cannot delete your own admin account.' })
  }

  const db = readDb()
  const idx = db.users.findIndex(u => u.id === id)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'User not found.' })
  }

  const userEventIds = new Set(db.events.filter(e => e.userId === id).map(e => e.id))
  db.users.splice(idx, 1)
  db.events = db.events.filter(e => e.userId !== id)
  db.guests = db.guests.filter(g => !userEventIds.has(g.eventId))
  writeDb(db)

  return { deleted: true }
})
