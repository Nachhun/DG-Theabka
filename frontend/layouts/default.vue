<template>
  <div class="min-h-screen flex flex-col bg-slate-50">
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <NuxtLink to="/" class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-700 to-amber-500 text-white font-extrabold flex items-center justify-center shadow-sm">
            DG
          </div>
          <div>
            <div class="font-extrabold text-slate-900 leading-tight">DG Invitation</div>
            <div class="text-[11px] font-semibold text-slate-500 tracking-wide">DG.THEABKA</div>
          </div>
        </NuxtLink>

        <nav class="hidden md:flex items-center gap-1">
          <NuxtLink
            to="/"
            class="px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100"
            exact-active-class="bg-blue-50 text-blue-700"
          >
            Templates
          </NuxtLink>
          <NuxtLink
            v-if="user"
            to="/me"
            class="px-3.5 py-2 rounded-lg text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100"
            active-class="bg-blue-50 text-blue-700"
          >
            Me
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/templates"
            class="px-3.5 py-2 rounded-lg text-sm font-semibold text-amber-700 hover:bg-amber-50"
            active-class="bg-amber-50 text-amber-800"
          >
            Admin Templates
          </NuxtLink>
          <NuxtLink
            v-if="user?.role === 'admin'"
            to="/admin/users"
            class="px-3.5 py-2 rounded-lg text-sm font-semibold text-amber-700 hover:bg-amber-50"
            active-class="bg-amber-50 text-amber-800"
          >
            Users &amp; MySQL
          </NuxtLink>
        </nav>

        <div class="flex items-center gap-2">
          <template v-if="user">
            <span
              class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold"
              :class="user.role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'"
            >
              {{ user.role.toUpperCase() }} &bull; {{ user.name }}
            </span>
            <button
              type="button"
              class="hidden md:inline-block px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 text-slate-700 hover:bg-slate-100"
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
          to="/admin/users"
          class="block px-3.5 py-2.5 rounded-xl text-sm font-semibold text-amber-800 hover:bg-amber-50"
          active-class="bg-amber-50 text-amber-900"
          @click="mobileMenuOpen = false"
        >
          Users &amp; MySQL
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

    <footer class="border-t border-slate-200 bg-white py-5 pb-20 md:pb-5 text-center text-xs text-slate-500">
      DG Invitation (DG.theabka) &mdash; Premium Digital Wedding &amp; Event Invitations
    </footer>

    <!-- Mobile App-Style Bottom Navigation Bar -->
    <nav
      v-if="user"
      aria-label="Mobile Navigation"
      class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-slate-200 shadow-lg"
    >
      <div class="grid h-14 text-[11px] font-bold" :class="user.role === 'admin' ? 'grid-cols-4' : 'grid-cols-3'">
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
          to="/admin/templates"
          class="flex flex-col items-center justify-center gap-0.5 text-amber-700"
          active-class="text-amber-900 bg-amber-50/70"
        >
          <span class="text-base leading-none">&#9881;</span>
          <span>Admin</span>
        </NuxtLink>
      </div>
    </nav>
  </div>
</template>

<script setup lang="ts">
const { user, fetchUser, logout } = useAuth()
const mobileMenuOpen = ref(false)
await fetchUser()
</script>
