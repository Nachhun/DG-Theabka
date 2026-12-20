<template>
  <div class="space-y-3">
    <div class="relative flex items-center py-1">
      <div class="flex-grow border-t border-slate-200" />
      <span class="mx-3 shrink-0 text-[11px] font-bold uppercase tracking-wider text-slate-400">
        Or continue with
      </span>
      <div class="flex-grow border-t border-slate-200" />
    </div>

    <div class="space-y-2.5">
      <!-- 1. Google Sign-In (Clean White Pill Style) -->
      <div v-if="providers.google.enabled" class="flex justify-center">
        <div ref="googleBtnRef" class="w-full flex justify-center min-h-[42px]" />
      </div>
      <button
        v-else
        type="button"
        :disabled="busy"
        class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-2xs"
        @click="showSetupHint('google')"
      >
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
          <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
          <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
          <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
        </svg>
        <span>Continue with Google</span>
      </button>

      <!-- 2. Telegram Login (Matching White Pill Style like Google!) -->
      <div v-if="providers.telegram.enabled" class="relative w-full max-w-[320px] mx-auto">
        <button
          type="button"
          :disabled="busy"
          class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-full border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-2xs pointer-events-none"
        >
          <svg class="w-4 h-4 shrink-0 text-[#229ED9]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M9.04 15.47 8.64 21c.57 0 .82-.25 1.12-.54l2.69-2.57 5.58 4.08c1.02.56 1.74.27 2.02-.94L23.7 3.93c.35-1.5-.54-2.09-1.54-1.72L1.88 10.03c-1.39.54-1.37 1.31-.24 1.66l5.18 1.62L18.85 5.7c.57-.38 1.09-.17.66.21L9.04 15.47z" />
          </svg>
          <span>Continue with Telegram</span>
        </button>
        <!-- Transparent official Telegram widget overlay so clicks open official Telegram auth popup while keeping exact Google-like styling -->
        <div
          ref="telegramBtnRef"
          class="absolute inset-0 opacity-0 overflow-hidden flex items-center justify-center cursor-pointer"
        />
      </div>
      <button
        v-else
        type="button"
        :disabled="busy"
        class="w-full max-w-[320px] mx-auto flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-full border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition shadow-2xs"
        @click="showSetupHint('telegram')"
      >
        <svg class="w-4 h-4 shrink-0 text-[#229ED9]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M9.04 15.47 8.64 21c.57 0 .82-.25 1.12-.54l2.69-2.57 5.58 4.08c1.02.56 1.74.27 2.02-.94L23.7 3.93c.35-1.5-.54-2.09-1.54-1.72L1.88 10.03c-1.39.54-1.37 1.31-.24 1.66l5.18 1.62L18.85 5.7c.57-.38 1.09-.17.66.21L9.04 15.47z" />
        </svg>
        <span>Continue with Telegram</span>
      </button>
      <p
        v-if="mounted && providers.telegram.enabled && !clientOriginOk"
        class="text-[11px] font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-2 rounded-xl leading-relaxed"
      >
        Telegram Login needs a public HTTPS domain registered with <code class="font-mono">@BotFather</code> (<code class="font-mono">/setdomain</code>). It cannot open a popup on localhost, so the button will not respond here.
      </p>
    </div>

    <p v-if="busy" class="text-center text-xs font-semibold text-blue-700">
      Verifying account...
    </p>
    <p v-if="localError" class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-3 py-2 rounded-xl leading-relaxed">
      {{ localError }}
    </p>
  </div>
</template>

<script setup lang="ts">
import type { User } from '~/types/invitation'

const emit = defineEmits<{
  (e: 'success', user: User): void
}>()

const { fetchUser } = useAuth()
const googleBtnRef = ref<HTMLElement | null>(null)
const telegramBtnRef = ref<HTMLElement | null>(null)
const busy = ref(false)
const localError = ref('')
const mounted = ref(false)
const clientOriginOk = ref(true)

const providers = reactive({
  google: { enabled: false, clientId: '' },
  telegram: { enabled: false, botUsername: '' }
})

function showSetupHint(provider: 'google' | 'telegram') {
  if (provider === 'google') {
    localError.value = 'Google Sign-In is ready — configure the Google Client ID in Admin → Settings.'
  } else {
    localError.value = 'Telegram Login is ready — add Bot Username and Bot Token in Admin → Settings (from @BotFather).'
  }
}

async function handleGoogleCredential(response: { credential?: string }) {
  if (!response?.credential || busy.value) return
  busy.value = true
  localError.value = ''
  try {
    const res = await $fetch<{ user: User }>('/api/auth/google', {
      method: 'POST',
      body: { credential: response.credential }
    })
    await fetchUser(true)
    emit('success', res.user)
  } catch (err: any) {
    localError.value = err?.data?.statusMessage || err?.data?.message || 'Google sign-in failed.'
  } finally {
    busy.value = false
  }
}

async function handleTelegramPayload(tgUser: Record<string, any>) {
  if (!tgUser?.hash || busy.value) return
  busy.value = true
  localError.value = ''
  try {
    const res = await $fetch<{ user: User }>('/api/auth/telegram', {
      method: 'POST',
      body: tgUser
    })
    await fetchUser(true)
    emit('success', res.user)
  } catch (err: any) {
    localError.value = err?.data?.statusMessage || err?.data?.message || 'Telegram sign-in failed.'
  } finally {
    busy.value = false
  }
}

function mountGoogleWidget() {
  if (!import.meta.client || !providers.google.enabled || !googleBtnRef.value) return
  const initGsi = () => {
    const g = (window as any).google
    if (!g?.accounts?.id || !googleBtnRef.value) return
    g.accounts.id.initialize({
      client_id: providers.google.clientId,
      callback: handleGoogleCredential
    })
    googleBtnRef.value.innerHTML = ''
    g.accounts.id.renderButton(googleBtnRef.value, {
      theme: 'outline',
      size: 'large',
      shape: 'pill',
      width: 320,
      text: 'continue_with'
    })
  }

  if ((window as any).google?.accounts?.id) {
    initGsi()
    return
  }

  const existing = document.querySelector('script[data-dg-gsi="1"]')
  if (!existing) {
    const s = document.createElement('script')
    s.src = 'https://accounts.google.com/gsi/client'
    s.async = true
    s.defer = true
    s.dataset.dgGsi = '1'
    s.onload = initGsi
    document.head.appendChild(s)
  } else {
    existing.addEventListener('load', initGsi, { once: true })
  }
}

function mountTelegramWidget() {
  if (!import.meta.client || !providers.telegram.enabled || !telegramBtnRef.value) return
  ;(window as any).onDgTelegramAuth = (tgUser: Record<string, any>) => {
    void handleTelegramPayload(tgUser)
  }
  telegramBtnRef.value.innerHTML = ''
  const s = document.createElement('script')
  s.async = true
  s.src = 'https://telegram.org/js/telegram-widget.js?22'
  s.setAttribute('data-telegram-login', providers.telegram.botUsername)
  s.setAttribute('data-size', 'large')
  s.setAttribute('data-radius', '12')
  s.setAttribute('data-onauth', 'onDgTelegramAuth(user)')
  s.setAttribute('data-request-access', 'write')
  telegramBtnRef.value.appendChild(s)
}

onMounted(async () => {
  const hostname = window.location.hostname
  clientOriginOk.value = !(hostname === 'localhost' || hostname === '127.0.0.1' || hostname === '[::1]' || hostname === '::1' || hostname.endsWith('.local'))
  mounted.value = true
  try {
    const res = await $fetch<typeof providers>('/api/auth/providers')
    if (res?.google) {
      providers.google.enabled = !!res.google.enabled
      providers.google.clientId = res.google.clientId || ''
    }
    if (res?.telegram) {
      providers.telegram.enabled = !!res.telegram.enabled
      providers.telegram.botUsername = res.telegram.botUsername || ''
    }
    await nextTick()
    if (providers.google.enabled) mountGoogleWidget()
    if (providers.telegram.enabled) mountTelegramWidget()
  } catch {
    // Keep clean fallback buttons
  }
})
</script>
