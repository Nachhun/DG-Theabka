import { readDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const user = requireUser(event)
  const db = readDb()

  const events = db.events
    .filter(e => user.role === 'admin' || e.userId === user.id)
    .map((e) => {
      const guests = db.guests.filter(g => g.eventId === e.id)
      const template = db.templates.find(t => t.id === e.templateId) || null
      return {
        ...e,
        templateName: template?.name || 'Custom',
        stats: {
          total: guests.length,
          sent: guests.filter(g => g.sendStatus === 'sent').length,
          opened: guests.filter(g => !!g.openedAt).length,
          attending: guests.filter(g => g.rsvp?.attendance === 'attending').length
        }
      }
    })

  return { events }
})
