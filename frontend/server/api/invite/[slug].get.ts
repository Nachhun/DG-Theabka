import { createError, getQuery, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'

export default defineEventHandler((event) => {
  const slug = getRouterParam(event, 'slug')
  const query = getQuery(event)
  const token = query.g ? String(query.g) : null
  const isPreview = query.preview === '1'

  const db = readDb()
  const foundEvent = db.events.find(e => e.slug === slug)
  if (!foundEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Invitation not found.' })
  }

  const template = db.templates.find(t => t.id === foundEvent.templateId) || db.templates[0]
  let guest = null

  if (token) {
    const idx = db.guests.findIndex(g => g.eventId === foundEvent.id && g.inviteToken === token)
    if (idx !== -1) {
      if (!isPreview) {
        db.guests[idx].openCount += 1
        if (!db.guests[idx].openedAt) {
          db.guests[idx].openedAt = new Date().toISOString()
        }
        writeDb(db)
      }
      guest = db.guests[idx]
    }
  }

  const wishes = db.guests
    .filter(g => g.eventId === foundEvent.id && g.rsvp?.wishMessage)
    .map(g => ({
      id: g.id,
      name: `${g.prefix} ${g.fullName}`.trim(),
      attendance: g.rsvp!.attendance,
      wishMessage: g.rsvp!.wishMessage,
      respondedAt: g.rsvp!.respondedAt
    }))
    .sort((a, b) => b.respondedAt.localeCompare(a.respondedAt))

  return { event: foundEvent, template, guest, wishes }
})
