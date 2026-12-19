import { readBody, createError } from 'h3'
import { readDb, writeDb, hashPassword, generateId, toPublicUser } from '~/server/utils/db'
import { setSessionCookie } from '~/server/utils/auth'
import { isValidEmail } from '~/server/utils/validation'

export default defineEventHandler(async (event) => {
  const body = await readBody(event)
  const name = String(body?.name || '').trim()
  const email = String(body?.email || '').trim().toLowerCase()
  const phone = String(body?.phone || '').trim()
  const password = String(body?.password || '')

  if (!name || !email || password.length < 4) {
    throw createError({ statusCode: 400, statusMessage: 'Name, email, and password (min 4 chars) are required.' })
  }
  if (!isValidEmail(email)) {
    throw createError({ statusCode: 400, statusMessage: 'Please provide a valid email address.' })
  }

  const db = readDb()
  if (db.users.some(u => u.email === email)) {
    throw createError({ statusCode: 409, statusMessage: 'Email is already registered.' })
  }

  const newUser = {
    id: generateId('usr_'),
    name,
    email,
    phone,
    role: 'user' as const,
    passwordHash: hashPassword(password),
    createdAt: new Date().toISOString()
  }

  db.users.push(newUser)
  writeDb(db)
  setSessionCookie(event, newUser.id)

  return { user: toPublicUser(newUser) }
})
