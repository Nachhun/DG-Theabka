import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'
import { isValidSendStatus, parsePositiveInt } from '~/server/utils/validation'

export default defineEventHandler(async (event) => {
  const user = requireUser(event)
  const eventId = getRouterParam(event, 'id')
  const guestId = getRouterParam(event, 'guestId')
  const body = await readBody(event)
  const db = readDb()

  const targetEvent = db.events.find(e => e.id === eventId)
  if (!targetEvent) {
    throw createError({ statusCode: 404, statusMessage: 'Event not found.' })
  }
  if (user.role !== 'admin' && targetEvent.userId !== user.id) {
    throw createError({ statusCode: 403, statusMessage: 'Access denied.' })
  }

  const idx = db.guests.findIndex(g => g.id === guestId && g.eventId === eventId)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'Guest not found.' })
  }

  const current = db.guests[idx]

  let nextFullName = current.fullName
  if (body?.fullName !== undefined) {
    nextFullName = String(body.fullName).trim()
    if (!nextFullName) {
      throw createError({ statusCode: 400, statusMessage: 'Guest name cannot be empty.' })
    }
  }

  if (body?.sendStatus !== undefined && !isValidSendStatus(body.sendStatus)) {
    throw createError({ statusCode: 400, statusMessage: 'Invalid sendStatus. Must be "not_sent" or "sent".' })
  }

  const nextSendStatus = body?.sendStatus !== undefined ? body.sendStatus : current.sendStatus
  const now = new Date().toISOString()

  db.guests[idx] = {
    ...current,
    prefix: body?.prefix !== undefined ? String(body.prefix).trim() : current.prefix,
    fullName: nextFullName,
    groupName: body?.groupName !== undefined ? (String(body.groupName).trim() || current.groupName) : current.groupName,
    phone: body?.phone !== undefined ? String(body.phone).trim() : current.phone,
    maxPax: body?.maxPax !== undefined ? parsePositiveInt(body.maxPax, current.maxPax, 1, 50) : current.maxPax,
    sendStatus: nextSendStatus,
    sentAt: nextSendStatus === 'sent' ? (current.sentAt || now) : null,
    updatedAt: now
  }

  writeDb(db)
  return { guest: db.guests[idx] }
})
