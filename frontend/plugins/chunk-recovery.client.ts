export default defineNuxtPlugin(() => {
  if (!import.meta.client) return

  // Automatically unregister any stale service workers on localhost so Vite HMR chunks never 500
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations().then((regs) => {
      regs.forEach(r => r.unregister().catch(() => {}))
    }).catch(() => {})
  }

  // Auto-recover once if a browser tab tries to load a stale Vite/Nuxt dynamic chunk
  window.addEventListener('vite:preloadError', () => {
    const key = 'dg_chunk_reloaded'
    if (!sessionStorage.getItem(key)) {
      sessionStorage.setItem(key, '1')
      window.location.reload()
    }
  })
})
