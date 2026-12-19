import { readBody, createError } from 'h3'
import { readDb, hashPassword, toPublicUser } from '~/server/utils/db'
import { setSessionCookie } from '~/server/utils/auth'

export default defineEventHandler(async (event) => {
  const body = await readBody(event)
  const email = String(body?.email || '').trim().toLowerCase()
  const password = String(body?.password || '')

  if (!email || !password) {
    throw createError({ statusCode: 400, statusMessage: 'Email and password are required.' })
  }

  const db = readDb()
  const user = db.users.find(u => u.email === email && u.passwordHash === hashPassword(password))

  if (!user) {
    throw createError({ statusCode: 401, statusMessage: 'Invalid email or password.' })
  }

  setSessionCookie(event, user.id)
  return { user: toPublicUser(user) }
})
