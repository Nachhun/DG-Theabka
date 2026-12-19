import { readBody, createError } from 'h3'
import { readDb, writeDb, generateId } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'
import { isValidEventStatus, sanitizeSchedule } from '~/server/utils/validation'
import type { InvitationEvent } from '~/types/invitation'

export default defineEventHandler(async (event) => {
  const user = requireUser(event)
  const body = await readBody(event)

  const title = String(body?.title || '').trim()
  if (!title) {
    throw createError({ statusCode: 400, statusMessage: 'Event title is required.' })
  }

  if (body?.status !== undefined && !isValidEventStatus(body.status)) {
    throw createError({ statusCode: 400, statusMessage: 'Invalid event status.' })
  }

  const db = readDb()
  const requestedTemplateId = typeof body?.templateId === 'string' ? body.templateId.trim() : ''
  const activeTemplate = requestedTemplateId
    ? db.templates.find(t => t.id === requestedTemplateId && t.isActive && !t.deletedAt)
    : db.templates.find(t => t.isActive && !t.deletedAt)

  if (!activeTemplate) {
    throw createError({
      statusCode: 400,
      statusMessage: requestedTemplateId
        ? 'Selected template is unavailable or inactive.'
        : 'No active template available.'
    })
  }

  const now = new Date().toISOString()
  const rawSlug = String(body?.slug || title)
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '') || 'event'
  const slug = `${rawSlug}-${Math.random().toString(36).slice(2, 6)}`
  const parsedSchedule = sanitizeSchedule(body?.schedule)

  const created: InvitationEvent = {
    id: generateId('evt_'),
    userId: user.id,
    templateId: activeTemplate.id,
    title,
    slug,
    eventType: String(body?.eventType || '').trim() || 'Wedding',
    hostLine: String(body?.hostLine || '').trim() || user.name,
    eventDate: String(body?.eventDate || '').trim() || '2026-12-30T17:00',
    venueName: String(body?.venueName || '').trim() || 'Phnom Penh',
    venueAddress: String(body?.venueAddress || '').trim(),
    mapUrl: String(body?.mapUrl || '').trim() || 'https://maps.google.com/?q=Phnom+Penh',
    greetingText: String(body?.greetingText || '').trim() ||
      'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមកម្មវិធីដ៏សប្បាយរីករាយនេះ។',
    messageTemplate: String(body?.messageTemplate || '').trim() ||
      'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ សូមចុចមើលធៀបអញ្ជើញ៖ {invite_url}',
    schedule: parsedSchedule && parsedSchedule.length
      ? parsedSchedule
      : [
          { time: '05:00 PM', title: 'ទទួលស្វាគមន៍ភ្ញៀវកិត្តិយស • Guest Arrival' },
          { time: '06:30 PM', title: 'ពិសាភោជនាហារ • Dinner Reception' }
        ],
    status: isValidEventStatus(body?.status) ? body.status : 'published',
    createdAt: now,
    updatedAt: now
  }

  db.events.unshift(created)
  writeDb(db)
  return { event: created }
})
