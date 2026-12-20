<template>
  <div class="min-h-screen flex flex-col bg-slate-50">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <NuxtLink to="/" class="flex items-center hover:opacity-95 transition">
          <BrandLogo size="md" />
        </NuxtLink>

        <nav class="hidden md:flex items-center gap-1 shrink-0">
          <NuxtLink
            to="/"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap"
            exact-active-class="bg-blue-50 text-blue-700"
          >
            Templates
          </NuxtLink>
          <NuxtLink
            v-if="user"
            to="/me"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 whitespace-nowrap"
            active-class="bg-blue-50 text-blue-700"
          >
            Me
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/templates"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-amber-700 hover:bg-amber-50 whitespace-nowrap"
            active-class="bg-amber-50 text-amber-800"
          >
            Admin Templates
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/orders"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-amber-700 hover:bg-amber-50 whitespace-nowrap inline-flex items-center gap-1.5"
            active-class="bg-amber-50 text-amber-800"
          >
            <span>KHQR &amp; Pricing</span>
            <span
              v-if="pendingOrdersCount > 0"
              class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-600 text-white leading-none"
            >
              {{ pendingOrdersCount }}
            </span>
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/users"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-amber-700 hover:bg-amber-50 whitespace-nowrap"
            active-class="bg-amber-50 text-amber-800"
          >
            Users
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/settings"
            class="px-2.5 lg:px-3.5 py-2 rounded-lg text-[13px] font-semibold text-amber-700 hover:bg-amber-50 whitespace-nowrap"
            active-class="bg-amber-50 text-amber-800"
          >
            Settings
          </NuxtLink>
        </nav>

        <div class="flex items-center gap-2 shrink-0">
          <template v-if="user">
            <span
              class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold whitespace-nowrap"
              :class="user.role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'"
            >
              {{ user.role.toUpperCase() }} &bull; {{ user.name }}
            </span>
            <button
              type="button"
              class="hidden md:inline-block px-3 py-2 rounded-lg text-[13px] font-semibold border border-slate-200 text-slate-700 hover:bg-slate-100 whitespace-nowrap"
              @click="logout"
            >
              Logout
            </button>
          </template>
          <template v-else>
            <NuxtLink to="/login" class="hidden md:inline-block px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-100">
              Sign In
            </NuxtLink>
            <NuxtLink to="/register" class="hidden md:inline-block px-4 py-2 rounded-lg text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm">
              Join Free
            </NuxtLink>
          </template>

          <!-- Mobile Hamburger Toggle -->
          <button
            type="button"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100"
            aria-label="Toggle Menu"
            @click="mobileMenuOpen = !mobileMenuOpen"
          >
            <span v-if="!mobileMenuOpen" class="text-lg font-bold">&#9776;</span>
            <span v-else class="text-lg font-bold">&times;</span>
          </button>
        </div>
      </div>

      <!-- Mobile Navigation Drawer -->
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5 shadow-sm">
        <NuxtLink
          to="/"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100"
          exact-active-class="bg-blue-50 text-blue-700"
          @click="mobileMenuOpen = false"
        >
          Templates
        </NuxtLink>
        <NuxtLink
          v-if="user"
          to="/me"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-100"
          active-class="bg-blue-50 text-blue-700"
          @click="mobileMenuOpen = false"
        >
          Me
        </NuxtLink>
        <NuxtLink
          v-if="user?.role === 'admin'"
          to="/admin/templates"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-50"
          active-class="bg-amber-50 text-amber-900"
          @click="mobileMenuOpen = false"
        >
          Admin Templates
        </NuxtLink>
        <NuxtLink
          v-if="user?.role === 'admin'"
          to="/admin/orders"
          class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-50"
          active-class="bg-amber-50 text-amber-900"
          @click="mobileMenuOpen = false"
        >
          <span>KHQR &amp; Pricing</span>
          <span
            v-if="pendingOrdersCount > 0"
            class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-600 text-white"
          >
            {{ pendingOrdersCount }} pending
          </span>
        </NuxtLink>
        <NuxtLink
          v-if="user?.role === 'admin'"
          to="/admin/users"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-50"
          active-class="bg-amber-50 text-amber-900"
          @click="mobileMenuOpen = false"
        >
          Users &amp; MySQL
        </NuxtLink>
        <NuxtLink
          v-if="user?.role === 'admin'"
          to="/admin/settings"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-50"
          active-class="bg-amber-50 text-amber-900"
          @click="mobileMenuOpen = false"
        >
          Settings
        </NuxtLink>

        <div class="pt-2 mt-2 border-t border-slate-100 flex items-center gap-2">
          <template v-if="user">
            <button
              type="button"
              class="w-full py-2.5 rounded-xl text-sm font-bold border border-slate-200 text-slate-700 hover:bg-slate-100"
              @click="mobileMenuOpen = false; logout()"
            >
              Logout ({{ user.name }})
            </button>
          </template>
          <template v-else>
            <NuxtLink to="/login" class="flex-1 text-center py-2.5 rounded-xl text-sm font-bold border border-slate-200 text-slate-700" @click="mobileMenuOpen = false">
              Sign In
            </NuxtLink>
            <NuxtLink to="/register" class="flex-1 text-center py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white" @click="mobileMenuOpen = false">
              Join Free
            </NuxtLink>
          </template>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <slot />
    </main>

    <footer class="border-t border-amber-200/70 bg-gradient-to-b from-white to-[#fffdf7] pt-10 pb-24 md:pb-8 text-slate-600">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-amber-200/50">
          <!-- Brand Column -->
          <div class="md:col-span-5 space-y-3">
            <NuxtLink to="/" class="inline-block">
              <BrandLogo size="md" />
            </NuxtLink>
            <p class="text-xs leading-relaxed text-slate-600 max-w-sm kh-text">
              ប្រព័ន្ធធៀបការឌីជីថលប្រណីត និងទំនើបសម្រាប់ពិធីមង្គលការ និងកម្មវិធីពិសេសនៅកម្ពុជា។
              Create personalized 3D &amp; classic digital invitations, manage guest lists, and track RSVPs effortlessly.
            </p>
          </div>

          <!-- Quick Links -->
          <div class="md:col-span-3 space-y-2.5 text-xs">
            <div class="font-extrabold uppercase tracking-wider text-[#9a6c0f]">Platform</div>
            <ul class="space-y-2 font-medium">
              <li>
                <NuxtLink to="/" class="hover:text-[#9a6c0f] transition">Browse 50+ Templates</NuxtLink>
              </li>
              <li>
                <NuxtLink to="/me" class="hover:text-[#9a6c0f] transition">My Orders &amp; Invitations</NuxtLink>
              </li>
              <li>
                <NuxtLink to="/dashboard" class="hover:text-[#9a6c0f] transition">Host Event Studio</NuxtLink>
              </li>
              <li v-if="!user">
                <NuxtLink to="/register" class="hover:text-[#9a6c0f] transition">Create Free Account</NuxtLink>
              </li>
            </ul>
          </div>

          <!-- Creator & Contact Column (Ouk Chhunna) -->
          <div class="md:col-span-4 space-y-2.5 text-xs">
            <div class="font-extrabold uppercase tracking-wider text-[#9a6c0f]">
              Creator &amp; Contact
            </div>
            <div class="rounded-2xl border border-amber-200/70 bg-white/90 p-3.5 shadow-xs space-y-2">
              <div>
                <div class="text-sm font-extrabold text-slate-900">Ouk Chhunna</div>
                <div class="text-[11px] font-medium text-[#20998b]">
                  Graphic Design Leader &bull; Full-Stack Developer &bull; AI
                </div>
              </div>
              <div class="space-y-1 text-[11px] text-slate-600">
                <div>
                  <a href="tel:0965900986" class="hover:text-[#9a6c0f] font-semibold transition">
                    Tel: 096 590 0986
                  </a>
                </div>
                <div>
                  <a href="mailto:chhunnaouk168@gmail.com" class="hover:text-[#9a6c0f] font-semibold transition">
                    Email: chhunnaouk168@gmail.com
                  </a>
                </div>
              </div>
              <div class="flex flex-wrap items-center gap-2 pt-1">
                <a
                  href="https://ouk-chhunna-portforlio.vercel.app/"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="px-3 py-1 rounded-full text-[11px] font-bold text-white shadow-xs transition hover:brightness-110"
                  style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
                >
                  Portfolio &rarr;
                </a>
                <a
                  href="https://www.linkedin.com/in/chhunna-ouk-1a195237a"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="px-2.5 py-1 rounded-full text-[11px] font-bold border border-slate-200 text-slate-700 hover:border-amber-400 hover:text-[#9a6c0f] transition"
                >
                  LinkedIn
                </a>
                <a
                  href="https://github.com/oukchhunna"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="px-2.5 py-1 rounded-full text-[11px] font-bold border border-slate-200 text-slate-700 hover:border-amber-400 hover:text-[#9a6c0f] transition"
                >
                  GitHub
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-500">
          <div>
            &copy; 2026 <span class="font-bold text-[#9a6c0f]">DG.Theabka</span> &mdash; Digital Wedding &amp; Event Invitations. All rights reserved.
          </div>
          <div>
            Designed &amp; built in Cambodia by
            <a
              href="https://ouk-chhunna-portforlio.vercel.app/"
              target="_blank"
              rel="noopener noreferrer"
              class="font-bold text-[#20998b] hover:underline"
            >
              Ouk Chhunna
            </a>
          </div>
        </div>
      </div>
    </footer>

    <!-- Mobile App-Style Bottom Navigation Bar -->
    <nav
      v-if="user"
      aria-label="Mobile Navigation"
      class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-slate-200 shadow-lg"
    >
      <div class="grid h-14 text-[11px] font-bold" :class="user.role === 'admin' ? 'grid-cols-5' : 'grid-cols-3'">
        <NuxtLink
          to="/"
          class="flex flex-col items-center justify-center gap-0.5 text-slate-500"
          exact-active-class="text-blue-700"
        >
          <span class="text-base leading-none">&#10022;</span>
          <span>Templates</span>
        </NuxtLink>
        <NuxtLink
          to="/me"
          class="flex flex-col items-center justify-center gap-0.5 text-slate-500"
          active-class="text-blue-700"
        >
          <span class="text-base leading-none">&#9733;</span>
          <span>My Orders</span>
        </NuxtLink>
        <NuxtLink
          to="/dashboard"
          class="flex flex-col items-center justify-center gap-0.5 text-slate-500"
          active-class="text-blue-700"
        >
          <span class="text-base leading-none">&#9998;</span>
          <span>Studio</span>
        </NuxtLink>
        <NuxtLink
          v-if="user.role === 'admin'"
          to="/admin/settings"
          class="flex flex-col items-center justify-center gap-0.5 text-amber-700"
          active-class="text-amber-900 bg-amber-50/70"
        >
          <span class="text-base leading-none">&#9881;</span>
          <span>Settings</span>
        </NuxtLink>
        <NuxtLink
          v-if="user.role === 'admin'"
          to="/admin/orders"
          class="relative flex flex-col items-center justify-center gap-0.5 text-amber-700"
          :class="route.path.startsWith('/admin') ? 'text-amber-900 bg-amber-50/70' : ''"
        >
          <span class="text-base leading-none">&#9965;</span>
          <span>Admin</span>
          <span
            v-if="pendingOrdersCount > 0"
            class="absolute top-1 right-4 w-2 h-2 rounded-full bg-rose-600"
          />
        </NuxtLink>
      </div>
    </nav>
  </div>
</template>

<script setup lang="ts">
const route = useRoute()
const { user, fetchUser, logout } = useAuth()
const mobileMenuOpen = ref(false)
const pendingOrdersCount = ref(0)

watch(() => route.fullPath, () => {
  mobileMenuOpen.value = false
})

await fetchUser()

if (user.value?.role === 'admin') {
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const s = await $fetch<{ pendingOrders?: number }>('/api/admin/stats', { headers })
    pendingOrdersCount.value = Number(s?.pendingOrders || 0)
  } catch {
    pendingOrdersCount.value = 0
  }
}
</script>
