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
const MAX_BODY_BYTES = 64 * 1024 * 1024 // 64 MB request body cap
const UPSTREAM_TIMEOUT_MS = 30_000
const STATE_CHANGING_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE']
const TOKEN_ISSUING_PATHS = ['/api/auth/login', '/api/auth/register', '/api/auth/google', '/api/auth/telegram']

export default defineEventHandler(async (event) => {
  // Never let browsers MIME-sniff proxy responses (also set on every error path below).
  setResponseHeader(event, 'X-Content-Type-Options', 'nosniff')

  const laravelBase = (process.env.LARAVEL_API_URL || 'http://127.0.0.1:8000').replace(/\/$/, '')
  const reqUrl = getRequestURL(event)
  const method = getMethod(event).toUpperCase()

  // (a) This proxy must only ever forward /api/* paths.
  if (!reqUrl.pathname.startsWith('/api/')) {
    setResponseStatus(event, 404)
    return { statusMessage: 'Not found.' }
  }

  // (b) CSRF / cross-site protection for state-changing methods.
  // GET/HEAD (and other safe methods) stay unrestricted.
  if (STATE_CHANGING_METHODS.includes(method)) {
    const fetchSite = (getHeader(event, 'sec-fetch-site') || '').toLowerCase()
    if (fetchSite === 'cross-site') {
      setResponseStatus(event, 403)
      return { statusMessage: 'Cross-site request blocked.' }
    }

    const origin = getHeader(event, 'origin')
    if (origin) {
      // Prefer the Host header (what the client actually addressed) over the
      // configured request URL, which may be rewritten by the dev server/proxy.
      const requestHost = (getHeader(event, 'host') || reqUrl.host || '').toLowerCase()
      let originHost = ''
      try {
        originHost = new URL(origin).host.toLowerCase()
      } catch {
        // Unparseable Origin (e.g. "null") is never a legitimate same-origin request.
        setResponseStatus(event, 403)
        return { statusMessage: 'Cross-site request blocked.' }
      }
      if (originHost !== requestHost) {
        setResponseStatus(event, 403)
        return { statusMessage: 'Cross-site request blocked.' }
      }
    }
    // Requests without Origin (curl, server-to-server) are allowed.
  }

  // (c) Request body size cap: reject early on Content-Length, and re-check the
  // actual bytes read in case the header was absent or lied.
  if (!['GET', 'HEAD'].includes(method)) {
    const contentLength = Number(getHeader(event, 'content-length') || '0')
    if (Number.isFinite(contentLength) && contentLength > MAX_BODY_BYTES) {
      setResponseStatus(event, 413)
      return { statusMessage: 'Payload too large.' }
    }
  }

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
    if (raw && raw.length > MAX_BODY_BYTES) {
      setResponseStatus(event, 413)
      return { statusMessage: 'Payload too large.' }
    }
    if (raw && raw.length > 0) {
      body = new Uint8Array(raw)
    }
  }

  // (d) Upstream fetch with a hard timeout; map network/timeout failures to 504
  // instead of letting the handler throw an opaque 500.
  const isLargeUploadRoute = reqUrl.pathname === '/api/upload' || reqUrl.pathname === '/api/templates/upload-zip'
  const upstreamTimeoutMs = isLargeUploadRoute ? 180_000 : UPSTREAM_TIMEOUT_MS
  let upstream: Response
  try {
    upstream = await fetch(targetUrl, {
      method,
      headers,
      body,
      signal: AbortSignal.timeout(upstreamTimeoutMs)
    })
  } catch {
    setResponseStatus(event, 504)
    return { statusMessage: 'Upstream API timeout or unreachable.' }
  }

  setResponseStatus(event, upstream.status)

  const disposition = upstream.headers.get('content-disposition')
  if (disposition) {
    setResponseHeader(event, 'Content-Disposition', disposition)
  }

  const rateLimit = upstream.headers.get('x-ratelimit-limit')
  if (rateLimit) setResponseHeader(event, 'X-RateLimit-Limit', rateLimit)
  const rateRem = upstream.headers.get('x-ratelimit-remaining')
  if (rateRem) setResponseHeader(event, 'X-RateLimit-Remaining', rateRem)

  // (e) 204 No Content must be returned with an empty body (not "{}").
  if (upstream.status === 204) {
    return null
  }

  let text: string
  try {
    text = await upstream.text()
  } catch {
    setResponseStatus(event, 504)
    return { statusMessage: 'Upstream API timeout or unreachable.' }
  }

  let parsed: any = null
  try {
    parsed = text ? JSON.parse(text) : {}
  } catch {
    // Non-JSON upstream response (e.g. plain text / file): preserve its content type.
    const upstreamContentType = upstream.headers.get('content-type')
    if (upstreamContentType) {
      setResponseHeader(event, 'Content-Type', upstreamContentType)
    }
    return text
  }

  // Persist Sanctum Bearer token in HttpOnly cookie on login / register / Google / Telegram OAuth
  if (upstream.ok && parsed?.token && TOKEN_ISSUING_PATHS.includes(reqUrl.pathname)) {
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
