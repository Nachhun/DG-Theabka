import { createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'

export default defineEventHandler((event) => {
  requireAdmin(event)
  const id = getRouterParam(event, 'id')
  const db = readDb()
  const idx = db.templates.findIndex(t => t.id === id && !t.deletedAt)

  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Template not found.' })
  }

  const inUse = db.events.some(e => e.templateId === id)
  if (inUse) {
    // Safe Soft-Delete: archive so live user invitations never break
    const now = new Date().toISOString()
    db.templates[idx].isActive = false
    db.templates[idx].deletedAt = now
    db.templates[idx].updatedAt = now
    writeDb(db)
    return { archived: true, message: 'Template is used by active events and has been safely archived.' }
  }

  db.templates.splice(idx, 1)
  writeDb(db)
  return { deleted: true }
})
