import crypto from 'node:crypto'
import type { H3Event } from 'h3'
import { getCookie, setCookie, deleteCookie, createError } from 'h3'
import { readDb, toPublicUser } from './db'
import type { User } from '~/types/invitation'

const COOKIE_NAME = 'dg_session'
const SESSION_SECRET = process.env.SESSION_SECRET || 'dg_invitation_session_secret_2026'

function signValue(val: string): string {
  const sig = crypto.createHmac('sha256', SESSION_SECRET).update(val).digest('hex')
  return `${val}.${sig}`
}

function verifyValue(signed: string): string | null {
  const parts = signed.split('.')
  if (parts.length !== 2) return null
  const [val, sig] = parts
  if (!val || !sig) return null
  const expected = crypto.createHmac('sha256', SESSION_SECRET).update(val).digest('hex')
  const sigBuf = Buffer.from(sig, 'utf-8')
  const expectedBuf = Buffer.from(expected, 'utf-8')
  if (sigBuf.length !== expectedBuf.length || !crypto.timingSafeEqual(sigBuf, expectedBuf)) {
    return null
  }
  return val
}

export function setSessionCookie(event: H3Event, userId: string): void {
  setCookie(event, COOKIE_NAME, signValue(userId), {
    httpOnly: true,
    sameSite: 'lax',
    path: '/',
    maxAge: 60 * 60 * 24 * 7
  })
}

export function clearSessionCookie(event: H3Event): void {
  deleteCookie(event, COOKIE_NAME, { path: '/' })
}

export function getSessionUser(event: H3Event): User | null {
  const raw = getCookie(event, COOKIE_NAME)
  if (!raw) return null
  const userId = verifyValue(raw)
  if (!userId) return null
  const db = readDb()
  const found = db.users.find(u => u.id === userId)
  return found ? toPublicUser(found) : null
}

export function requireUser(event: H3Event): User {
  const user = getSessionUser(event)
  if (!user) {
    throw createError({ statusCode: 401, statusMessage: 'Please log in to continue.' })
  }
  return user
}

export function requireAdmin(event: H3Event): User {
  const user = requireUser(event)
  if (user.role !== 'admin') {
    throw createError({ statusCode: 403, statusMessage: 'Admin access required.' })
  }
  return user
}
