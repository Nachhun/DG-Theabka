import { createError, getRouterParam } from 'h3'
import { readDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const user = requireUser(event)
  const id = getRouterParam(event, 'id')
  const db = readDb()

  const found = db.events.find(e => e.id === id)
  if (!found) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && found.userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const guests = db.guests.filter(g => g.eventId === found.id)
  const template = db.templates.find(t => t.id === found.templateId) || null

  return { event: found, template, guests }
})
