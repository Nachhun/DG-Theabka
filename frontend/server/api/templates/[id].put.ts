import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'
import { isValidLayoutKey, normalizeTemplateUiConfig } from '~/server/utils/validation'

export default defineEventHandler(async (event) => {
  requireAdmin(event)
  const id = getRouterParam(event, 'id')
  const body = await readBody(event)

  const db = readDb()
  const idx = db.templates.findIndex(t => t.id === id && !t.deletedAt)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Template not found.' })
  }

  const current = db.templates[idx]
  let nextName = current.name
  if (body?.name !== undefined) {
    nextName = String(body.name).trim()
    if (!nextName) {
      throw createError({ statusCode: 400, statusMessage: 'Template name cannot be empty.' })
    }
  }

  if (body?.layoutKey !== undefined && !isValidLayoutKey(body.layoutKey)) {
    throw createError({ statusCode: 400, statusMessage: 'Invalid template layoutKey.' })
  }

  db.templates[idx] = {
    ...current,
    name: nextName,
    category: body?.category !== undefined ? (String(body.category).trim() || current.category) : current.category,
    layoutKey: body?.layoutKey !== undefined ? body.layoutKey : current.layoutKey,
    description: body?.description !== undefined ? String(body.description).trim() : current.description,
    uiConfig: body?.uiConfig !== undefined
      ? normalizeTemplateUiConfig(body.uiConfig, current.uiConfig)
      : current.uiConfig,
    isActive: typeof body?.isActive === 'boolean' ? body.isActive : current.isActive,
    updatedAt: new Date().toISOString()
  }

  writeDb(db)
  return { template: db.templates[idx] }
})
