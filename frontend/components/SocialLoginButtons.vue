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
      <!-- 1. Google Sign-In -->
      <div v-if="providers.google.enabled" class="flex justify-center">
        <div ref="googleBtnRef" class="w-full flex justify-center min-h-[42px]" />
      </div>
      <button
        v-else
        type="button"
        :disabled="busy"
        class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-700 hover:bg-slate-50 transition shadow-2xs"
        @click="showSetupHint('google')"
      >
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.8-5.5 3.8-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.9 1.5l2.7-2.6C16.9 3.2 14.7 2.2 12 2.2 6.6 2.2 2.2 6.6 2.2 12s4.4 9.8 9.8 9.8c5.7 0 9.4-4 9.4-9.6 0-.6-.1-1.1-.2-1.6H12z" />
        </svg>
        <span>Continue with Google</span>
      </button>

      <!-- 2. Telegram Login -->
      <div v-if="providers.telegram.enabled" class="flex justify-center">
        <div ref="telegramBtnRef" class="w-full flex justify-center min-h-[40px]" />
      </div>
      <button
        v-else
        type="button"
        :disabled="busy"
        class="w-full flex items-center justify-center gap-2.5 py-2.5 px-4 rounded-xl bg-[#229ED9] text-white text-sm font-bold hover:brightness-105 transition shadow-2xs"
        @click="showSetupHint('telegram')"
      >
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
          <path d="M9.04 15.47 8.64 21c.57 0 .82-.25 1.12-.54l2.69-2.57 5.58 4.08c1.02.56 1.74.27 2.02-.94L23.7 3.93c.35-1.5-.54-2.09-1.54-1.72L1.88 10.03c-1.39.54-1.37 1.31-.24 1.66l5.18 1.62L18.85 5.7c.57-.38 1.09-.17.66.21L9.04 15.47z" />
        </svg>
        <span>Continue with Telegram</span>
      </button>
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

const providers = reactive({
  google: { enabled: false, clientId: '' },
  telegram: { enabled: false, botUsername: '' }
})

function showSetupHint(provider: 'google' | 'telegram') {
  if (provider === 'google') {
    localError.value = 'Google Sign-In is ready — add your free GOOGLE_CLIENT_ID in backend/.env to activate the live Google popup.'
  } else {
    localError.value = 'Telegram Login is ready — add TELEGRAM_BOT_USERNAME and TELEGRAM_BOT_TOKEN (from @BotFather) in backend/.env to activate.'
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
