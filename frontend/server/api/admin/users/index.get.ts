import { readDb, toPublicUser } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  requireAdmin(event)
  const db = readDb()

  const users = db.users.map(u => ({
    ...toPublicUser(u),
    eventsCount: db.events.filter(e => e.userId === u.id).length
  }))

  return { users }
})
