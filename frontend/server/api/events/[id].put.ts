import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'
import { isValidEventStatus, sanitizeSchedule } from '~/server/utils/validation'

export default defineEventHandler(async (event) => {
  const user = requireUser(event)
  const id = getRouterParam(event, 'id')
  const body = await readBody(event)
  const db = readDb()

  const idx = db.events.findIndex(e => e.id === id)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && db.events[idx].userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const current = db.events[idx]

  let nextTitle = current.title
  if (body?.title !== undefined) {
    nextTitle = String(body.title).trim()
    if (!nextTitle) {
      throw createError({ statusCode: 400, statusMessage: 'Event title cannot be empty.' })
    }
  }

  let nextTemplateId = current.templateId
  if (body?.templateId !== undefined && body.templateId !== current.templateId) {
    const candidateId = String(body.templateId).trim()
    const validTemplate = db.templates.find(t => t.id === candidateId && !t.deletedAt)
    if (!validTemplate) {
      throw createError({ statusCode: 400, statusMessage: 'Selected template does not exist.' })
    }
    nextTemplateId = validTemplate.id
  }

  if (body?.status !== undefined && !isValidEventStatus(body.status)) {
    throw createError({ statusCode: 400, statusMessage: 'Invalid event status.' })
  }

  const parsedSchedule = body?.schedule !== undefined ? sanitizeSchedule(body.schedule) : null

  db.events[idx] = {
    ...current,
    title: nextTitle,
    templateId: nextTemplateId,
    eventType: body?.eventType !== undefined ? String(body.eventType).trim() : current.eventType,
    hostLine: body?.hostLine !== undefined ? String(body.hostLine).trim() : current.hostLine,
    eventDate: body?.eventDate !== undefined ? String(body.eventDate).trim() : current.eventDate,
    venueName: body?.venueName !== undefined ? String(body.venueName).trim() : current.venueName,
    venueAddress: body?.venueAddress !== undefined ? String(body.venueAddress).trim() : current.venueAddress,
    mapUrl: body?.mapUrl !== undefined ? String(body.mapUrl).trim() : current.mapUrl,
    greetingText: body?.greetingText !== undefined ? String(body.greetingText).trim() : current.greetingText,
    messageTemplate: body?.messageTemplate !== undefined ? String(body.messageTemplate).trim() : current.messageTemplate,
    schedule: parsedSchedule !== null ? parsedSchedule : current.schedule,
    khqrGift: body?.khqrGift !== undefined ? body.khqrGift : current.khqrGift,
    galleryImages: Array.isArray(body?.galleryImages) ? body.galleryImages.map((u: unknown) => String(u).trim()).filter(Boolean) : current.galleryImages,
    bgMusicUrl: body?.bgMusicUrl !== undefined ? String(body.bgMusicUrl).trim() : current.bgMusicUrl,
    status: body?.status !== undefined ? body.status : current.status,
    updatedAt: new Date().toISOString()
  }

  writeDb(db)
  return { event: db.events[idx] }
})
