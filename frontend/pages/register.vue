<template>
  <div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-7">
      <template v-if="!user">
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
      </template>
      <div v-else class="py-6 text-center space-y-3">
        <p class="text-sm font-semibold text-slate-700">
          You are already signed in as <span class="font-extrabold">{{ user.name }}</span>.
        </p>
        <p class="text-xs text-slate-500">Redirecting to your account…</p>
        <NuxtLink
          :to="meTarget()"
          class="inline-block px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800"
        >
          Continue
        </NuxtLink>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Join Free — DG Invitation' })
const route = useRoute()
const { user, fetchUser, register } = useAuth()
const redirecting = ref(false)

function meTarget() {
  const tpl = route.query.template ? `?create=1&template=${encodeURIComponent(String(route.query.template))}` : ''
  return `/me${tpl}`
}

async function goAfterLogin(u: any) {
  if (!u || redirecting.value) return
  redirecting.value = true
  const target = meTarget()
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
const form = reactive({ name: '', email: '', phone: '', password: '' })
const loading = ref(false)
const errorMsg = ref('')

async function onSubmit() {
  loading.value = true
  errorMsg.value = ''
  try {
    const u = await register(form)
    await goAfterLogin(u)
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Registration failed.'
  } finally {
    loading.value = false
  }
}
async function onSocialSuccess() {
  await goAfterLogin(user.value)
}
</script>
