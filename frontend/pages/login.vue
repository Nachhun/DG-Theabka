<template>
  <div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
      <template v-if="!user">
      <div class="mb-4">
        <BrandLogo size="sm" />
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Welcome Back</h1>
      <p class="text-sm text-slate-500 mb-6 kh-text">
        Sign in to manage your digital invitations &amp; guest list.
      </p>

      <form class="space-y-4" @submit.prevent="onSubmit">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
          <input
            v-model="email"
            type="email"
            required
            autocomplete="email"
            placeholder="you@example.com"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
          <div class="relative">
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              required
              autocomplete="current-password"
              placeholder="Enter your password"
              class="w-full px-3.5 py-2.5 pr-16 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
            <button
              type="button"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-500 hover:text-slate-800"
              @click="showPassword = !showPassword"
            >
              {{ showPassword ? 'Hide' : 'Show' }}
            </button>
          </div>
        </div>

        <p v-if="errorMsg" class="text-xs font-semibold text-red-600 bg-red-50 border border-red-200 px-3.5 py-2.5 rounded-xl">
          {{ errorMsg }}
        </p>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50 shadow-sm transition"
        >
          {{ loading ? 'Signing in...' : 'Sign In' }}
        </button>
      </form>

      <div class="mt-5">
        <SocialLoginButtons @success="onSocialSuccess" />
      </div>

      <p class="mt-6 text-center text-xs text-slate-500">
        New here?
        <NuxtLink to="/register" class="font-bold text-blue-700 hover:underline">Create a free account</NuxtLink>
      </p>
      </template>
      <div v-else class="py-6 text-center space-y-3">
        <p class="text-sm font-semibold text-slate-700">
          You are already signed in as <span class="font-extrabold">{{ user.name }}</span>.
        </p>
        <p class="text-xs text-slate-500">Redirecting to your account…</p>
        <NuxtLink
          :to="user.role === 'admin' ? '/admin/templates' : '/me'"
          class="inline-block px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800"
        >
          Continue
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Sign In — DG Invitation' })
const { user, fetchUser, login } = useAuth()
const redirecting = ref(false)

async function goAfterLogin(u: { role?: string } | null) {
  if (!u || redirecting.value) return
  redirecting.value = true
  const target = u.role === 'admin' ? '/admin/templates' : '/me'
  try {
    await navigateTo(target)
  } catch {
    if (import.meta.client) window.location.assign(target)
  } finally {
    redirecting.value = false
  }
}

await fetchUser()
if (user.value) {
  await goAfterLogin(user.value)
}

watch(user, (u) => {
  if (u) void goAfterLogin(u)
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
    await goAfterLogin(loggedIn)
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Invalid email or password.'
  } finally {
    loading.value = false
  }
}
async function onSocialSuccess(loggedIn: { role?: string }) {
  await goAfterLogin(loggedIn)
}
</script>
