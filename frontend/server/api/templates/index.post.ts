import { readBody, createError } from 'h3'
import { readDb, writeDb, generateId } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'
import { isValidLayoutKey, normalizeTemplateUiConfig } from '~/server/utils/validation'
import type { InvitationTemplate } from '~/types/invitation'

export default defineEventHandler(async (event) => {
  requireAdmin(event)
  const body = await readBody(event)

  const name = String(body?.name || '').trim()
  if (!name) {
    throw createError({ statusCode: 400, statusMessage: 'Template name is required.' })
  }

  if (body?.layoutKey !== undefined && !isValidLayoutKey(body.layoutKey)) {
    throw createError({ statusCode: 400, statusMessage: 'Invalid template layoutKey.' })
  }

  const db = readDb()
  const now = new Date().toISOString()
  const baseSlug = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'template'

  const created: InvitationTemplate = {
    id: generateId('tpl_'),
    name,
    slug: `${baseSlug}-${Math.random().toString(36).slice(2, 6)}`,
    category: String(body?.category || '').trim() || 'Wedding',
    layoutKey: isValidLayoutKey(body?.layoutKey) ? body.layoutKey : 'khmer-royal',
    description: String(body?.description || '').trim(),
    uiConfig: normalizeTemplateUiConfig(body?.uiConfig),
    isActive: body?.isActive !== false,
    deletedAt: null,
    createdAt: now,
    updatedAt: now
  }

  db.templates.unshift(created)
  writeDb(db)
  return { template: created }
})
