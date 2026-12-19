import { readBody, createError, getRouterParam } from 'h3'
import { readDb, writeDb, toPublicUser } from '~/server/utils/db'
import { requireAdmin } from '~/server/utils/auth'

export default defineEventHandler(async (event) => {
  const admin = requireAdmin(event)
  const id = getRouterParam(event, 'id')
  const body = await readBody(event)
  const role = body?.role

  if (role !== 'admin' && role !== 'user') {
    throw createError({ statusCode: 400, statusMessage: 'Role must be admin or user.' })
  }
  if (id === admin.id && role !== 'admin') {
    throw createError({ statusCode: 400, statusMessage: 'You cannot demote your own admin account.' })
  }

  const db = readDb()
  const idx = db.users.findIndex(u => u.id === id)
  if (idx === -1) {
    throw createError({ statusCode: 404, statusMessage: 'User not found.' })
  }

  db.users[idx].role = role
  writeDb(db)
  return { user: toPublicUser(db.users[idx]) }
})
