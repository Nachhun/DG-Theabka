<template>
  <div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
      <h1 class="text-2xl font-extrabold text-slate-900 mb-1">Join DG Invitation</h1>
      <p class="text-sm text-slate-500 mb-6">Create your account to build events, CRUD guest lists, and send invitations self-by-self.</p>

      <form class="space-y-4" @submit.prevent="onSubmit">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Name</label>
          <input
            v-model="form.name"
            type="text"
            required
            placeholder="e.g. Sokha & Dara"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
          <input
            v-model="form.email"
            type="email"
            required
            placeholder="you@example.com"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Phone / Telegram (Optional)</label>
          <input
            v-model="form.phone"
            type="text"
            placeholder="012 345 678"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
          />
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
          <input
            v-model="form.password"
            type="password"
            required
            minlength="4"
            placeholder="At least 4 characters"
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
          {{ loading ? 'Creating account...' : 'Create Account' }}
        </button>
      </form>

      <div class="mt-5">
        <SocialLoginButtons @success="onSocialSuccess" />
      </div>

      <p class="mt-5 text-center text-xs text-slate-500">
        Already have an account?
        <NuxtLink to="/login" class="font-bold text-blue-700 hover:underline">Sign In</NuxtLink>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Join Free — DG Invitation' })
const route = useRoute()
const { user, fetchUser, register } = useAuth()
await fetchUser()
if (user.value) {
  await navigateTo('/me')
}
const form = reactive({ name: '', email: '', phone: '', password: '' })
const loading = ref(false)
const errorMsg = ref('')

async function onSubmit() {
  loading.value = true
  errorMsg.value = ''
  try {
    await register(form)
    const tpl = route.query.template ? `?create=1&template=${encodeURIComponent(String(route.query.template))}` : ''
    await navigateTo(`/me${tpl}`)
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Registration failed.'
  } finally {
    loading.value = false
  }
}
async function onSocialSuccess() {
  const tpl = route.query.template ? `?create=1&template=${encodeURIComponent(String(route.query.template))}` : ''
  await navigateTo(`/me${tpl}`)
}
</script>
