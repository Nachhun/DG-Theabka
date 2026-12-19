import { getQuery } from 'h3'
import { readDb } from '~/server/utils/db'
import { getSessionUser } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  const query = getQuery(event)
  const sessionUser = getSessionUser(event)
  // Security standard: only authenticated Admins may view inactive/draft templates via ?all=1
  const includeInactive = query.all === '1' && sessionUser?.role === 'admin'
  const db = readDb()

  const templates = db.templates
    .filter(t => !t.deletedAt && (includeInactive || t.isActive))
    .map(t => ({
      ...t,
      eventsCount: db.events.filter(e => e.templateId === t.id).length
    }))

  return { templates }
})
