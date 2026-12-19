<template>
  <div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
      <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Sign In to DG Invitation</h1>
      <p class="text-sm text-slate-500 mb-6">Access your Host Event Dashboard or Admin Template Studio.</p>

      <!-- Quick Demo Fill Buttons -->
      <div class="grid grid-cols-2 gap-2.5 mb-6">
        <button
          type="button"
          class="px-3 py-2 rounded-xl text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100"
          @click="fillDemo('user@dg.com', 'user123')"
        >
          Fill Demo Host
        </button>
        <button
          type="button"
          class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100"
          @click="fillDemo('admin@dg.com', 'admin123')"
        >
          Fill Demo Admin
        </button>
      </div>

      <form class="space-y-4" @submit.prevent="onSubmit">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
          <input
            v-model="email"
            type="email"
            required
            placeholder="you@example.com"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
          <input
            v-model="password"
            type="password"
            required
            placeholder="••••••••"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <p v-if="errorMsg" class="text-xs font-semibold text-red-600 bg-red-50 px-3 py-2 rounded-lg">
          {{ errorMsg }}
        </p>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50"
        >
          {{ loading ? 'Signing in...' : 'Sign In' }}
        </button>
      </form>

      <p class="mt-5 text-center text-xs text-slate-500">
        New host?
        <NuxtLink to="/register" class="font-bold text-blue-700 hover:underline">Join DG Invitation</NuxtLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Sign In — DG Invitation' })
const { user, fetchUser, login } = useAuth()
await fetchUser()
if (user.value) {
  await navigateTo(user.value.role === 'admin' ? '/admin/templates' : '/me')
}
const email = ref('')
const password = ref('')
const loading = ref(false)
const errorMsg = ref('')

function fillDemo(e: string, p: string) {
  email.value = e
  password.value = p
}

async function onSubmit() {
  loading.value = true
  errorMsg.value = ''
  try {
    const loggedIn = await login(email.value, password.value)
    await navigateTo(loggedIn.role === 'admin' ? '/admin/templates' : '/me')
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Login failed. Please check credentials.'
  } finally {
    loading.value = false
  }
}
</script>
