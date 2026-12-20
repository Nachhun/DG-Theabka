const securityHeaders = {
  'X-Frame-Options': 'SAMEORIGIN',
  'X-Content-Type-Options': 'nosniff',
  'Referrer-Policy': 'strict-origin-when-cross-origin',
  'Permissions-Policy': 'camera=(self), microphone=(), geolocation=()',
  'Cross-Origin-Opener-Policy': 'same-origin-allow-popups',
  'Content-Security-Policy':
    "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://accounts.google.com https://telegram.org https://oauth.telegram.org; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: blob: https:; media-src 'self' blob: https:; connect-src 'self' ws: wss: https:; frame-src 'self' https://accounts.google.com https://oauth.telegram.org https://t.me; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'"
}

export default defineNuxtConfig({
  compatibilityDate: '2025-03-01',
  devtools: { enabled: false },
  modules: ['@nuxtjs/tailwindcss'],
  css: ['~/assets/css/main.css'],
  runtimeConfig: {
    public: {
      // Demo helper UI / credentials are only exposed when explicitly enabled.
      demoMode: process.env.DEMO_MODE === 'true'
    }
  },
  routeRules: {
    '/**': { headers: securityHeaders }
  },
  vite: {
    server: {
      // Allow tunnel hosts (e.g. Cloudflare quick tunnel) in dev.
      allowedHosts: ['.trycloudflare.com', 'localhost', '127.0.0.1']
    },
    preview: {
      allowedHosts: ['.trycloudflare.com']
    }
  },
  app: {
    head: {
      title: 'DG.Theabka — ធៀបការឌីជីថល Digital Invitation',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'Create personalized digital invitations, manage guest lists, and send self-by-self.' }
      ],
      link: [
        { rel: 'icon', type: 'image/svg+xml', href: '/brand/dg-theabka-mark.svg' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        {
          rel: 'stylesheet',
          href: 'https://fonts.googleapis.com/css2?family=Alex+Brush&family=Battambang:wght@400;700;900&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Fasthand&family=Great+Vibes&family=Kantumruy+Pro:wght@400;500;600;700&family=Moul&family=Moulpali&family=Noto+Sans+Khmer:wght@400;500;600;700&family=Noto+Serif+Khmer:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap'
        }
      ]
    }
  }
})
