import { readBody, createError } from 'h3'
import { readDb, writeDb, toPublicUser } from '~/server/utils/db'
import { requireUser } from '~/server/utils/auth'

export default defineEventHandler(async (event) => {
  const sessionUser = requireUser(event)
  const body = await readBody(event)

  const name = String(body?.name || '').trim()
  const phone = String(body?.phone || '').trim()

  if (!name) {
    throw createError({ statusCode: 400, statusMessage: 'Full name is required.' })
  }

  const db = readDb()
  const idx = db.users.findIndex(u => u.id === sessionUser.id)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'User not found.' })
  }

  db.users[idx].name = name
  db.users[idx].phone = phone
  writeDb(db)

  return { user: toPublicUser(db.users[idx]) }
})
