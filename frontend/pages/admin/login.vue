<template>
  <div class="min-h-screen bg-slate-950 flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">
      <div class="flex items-center gap-3 mb-6">
        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 text-slate-950 font-extrabold flex items-center justify-center">
          DG
        </div>
        <div>
          <div class="text-xs font-bold uppercase tracking-widest text-amber-400">Restricted Portal</div>
          <h1 class="text-xl font-extrabold text-white">Administrator Sign In</h1>
        </div>
      </div>

      <template v-if="!(user && user.role === 'admin')">
      <form class="space-y-4" @submit.prevent="onSubmit">
        <div>
          <label class="block text-xs font-bold text-slate-300 mb-1.5">Admin Email</label>
          <input
            v-model="email"
            type="email"
            required
            autocomplete="email"
            placeholder="admin@domain.com"
            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-500"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-300 mb-1.5">Password</label>
          <div class="relative">
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              required
              autocomplete="current-password"
              placeholder="Enter admin password"
              class="w-full px-3.5 py-2.5 pr-16 rounded-xl bg-slate-800 border border-slate-700 text-white text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-amber-500"
            />
            <button
              type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 hover:text-white"
              @click="showPassword = !showPassword"
            >
              {{ showPassword ? 'Hide' : 'Show' }}
            </button>
          </div>
        </div>

        <p v-if="errorMsg" class="text-xs font-semibold text-red-300 bg-red-950/70 border border-red-800 px-3.5 py-2.5 rounded-xl">
          {{ errorMsg }}
        </p>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-2.5 rounded-xl font-bold text-sm bg-amber-500 text-slate-950 hover:bg-amber-400 disabled:opacity-50 transition"
        >
          {{ loading ? 'Verifying...' : 'Sign In to Admin Panel' }}
        </button>
      </form>
      </template>
      <div v-else class="py-6 text-center space-y-2">
        <p class="text-sm font-semibold text-white">
          Signed in as admin <span class="font-extrabold">{{ user.name }}</span>
        </p>
        <p class="text-xs text-slate-400">Redirecting to the admin panel…</p>
      </div>

      <div class="mt-6 pt-5 border-t border-slate-800 text-center">
        <NuxtLink to="/" class="text-xs font-semibold text-slate-400 hover:text-white">
          &larr; Return to Templates
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
definePageMeta({ layout: 'blank' })
useHead({ title: 'Admin Sign In — DG Invitation' })

const { user, fetchUser, login } = useAuth()
const redirecting = ref(false)

async function goAfterLogin(u: { role?: string } | null) {
  if (!u || u.role !== 'admin' || redirecting.value) return
  redirecting.value = true
  const target = '/admin/templates'
  try {
    await navigateTo(target)
  } catch {
    if (import.meta.client) window.location.assign(target)
  } finally {
    redirecting.value = false
  }
}

await fetchUser()
if (user.value?.role === 'admin') {
  await goAfterLogin(user.value)
}

watch(user, (u) => {
  if (u?.role === 'admin') void goAfterLogin(u)
})

const email = ref('')
const password = ref('')
const showPassword = ref(false)
const loading = ref(false)
const errorMsg = ref('')

async function onSubmit() {
  loading.value = true
  errorMsg.value = ''
  try {
    const loggedIn = await login(email.value, password.value)
    if (loggedIn.role !== 'admin') {
      await $fetch('/api/auth/logout', { method: 'POST' })
      user.value = null
      errorMsg.value = 'Admin privileges are required for this portal.'
      return
    }
    await goAfterLogin(loggedIn)
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Invalid administrator credentials.'
  } finally {
    loading.value = false
  }
}
</script>
