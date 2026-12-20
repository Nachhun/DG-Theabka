import {
  getCookie,
  setCookie,
  deleteCookie,
  getRequestURL,
  getMethod,
  getHeader,
  readRawBody,
  setResponseStatus,
  setResponseHeader
} from 'h3'

const TOKEN_COOKIE = 'dg_laravel_token'

export default defineEventHandler(async (event) => {
  const laravelBase = (process.env.LARAVEL_API_URL || 'http://127.0.0.1:8000').replace(/\/$/, '')
  const reqUrl = getRequestURL(event)
  const method = getMethod(event).toUpperCase()
  const targetUrl = `${laravelBase}${reqUrl.pathname}${reqUrl.search}`

  const headers: Record<string, string> = {
    Accept: 'application/json'
  }

  const token = getCookie(event, TOKEN_COOKIE)
  if (token) {
    headers.Authorization = `Bearer ${token}`
  }

  const contentType = getHeader(event, 'content-type')
  if (contentType) {
    headers['Content-Type'] = contentType
  }

  let body: BodyInit | undefined
  if (!['GET', 'HEAD'].includes(method)) {
    const raw = await readRawBody(event, false)
    if (raw && raw.length > 0) {
      body = new Uint8Array(raw)
    }
  }

  const upstream = await fetch(targetUrl, {
    method,
    headers,
    body
  })

  setResponseStatus(event, upstream.status)

  const disposition = upstream.headers.get('content-disposition')
  if (disposition) {
    setResponseHeader(event, 'Content-Disposition', disposition)
  }

  const rateLimit = upstream.headers.get('x-ratelimit-limit')
  if (rateLimit) setResponseHeader(event, 'X-RateLimit-Limit', rateLimit)
  const rateRem = upstream.headers.get('x-ratelimit-remaining')
  if (rateRem) setResponseHeader(event, 'X-RateLimit-Remaining', rateRem)

  const text = await upstream.text()
  let parsed: any = null
  try {
    parsed = text ? JSON.parse(text) : {}
  } catch {
    return text
  }

  // Persist Sanctum Bearer token in HttpOnly cookie on login / register / Google / Telegram OAuth
  if (
    upstream.ok &&
    parsed?.token &&
    ['/api/auth/login', '/api/auth/register', '/api/auth/google', '/api/auth/telegram'].includes(reqUrl.pathname)
  ) {
    setCookie(event, TOKEN_COOKIE, String(parsed.token), {
      httpOnly: true,
      sameSite: 'lax',
      secure: process.env.NODE_ENV === 'production',
      path: '/',
      maxAge: 60 * 60 * 24 * 7
    })
    delete parsed.token
  }

  // Clear token cookie on logout
  if (reqUrl.pathname === '/api/auth/logout') {
    deleteCookie(event, TOKEN_COOKIE, { path: '/' })
  }

  // Normalize Laravel `message` to `statusMessage` so Nuxt error alerts display cleanly
  if (!upstream.ok && parsed && typeof parsed === 'object' && parsed.message && !parsed.statusMessage) {
    parsed.statusMessage = parsed.message
  }

  return parsed
})
