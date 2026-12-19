import { readDb } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'

export interface AdminPlatformStats {
  totalUsers: number
  totalEvents: number
  totalGuests: number
  activeTemplates: number
  totalRsvps: number
}

export default defineEventHandler((event): AdminPlatformStats => {
  requireAdmin(event)
  const db = readDb()

  return {
    totalUsers: db.users.length,
    totalEvents: db.events.length,
    totalGuests: db.guests.length,
    activeTemplates: db.templates.filter(t => t.isActive && !t.deletedAt).length,
    totalRsvps: db.guests.filter(g => g.rsvp !== null).length
  }
})
