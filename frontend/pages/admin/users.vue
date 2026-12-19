<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <div v-if="!user || user.role !== 'admin'" class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center">
      <h2 class="text-lg font-bold text-amber-900 mb-2">Admin Access Required</h2>
      <p class="text-sm text-amber-800 mb-4">Please sign in through the restricted Administrator Portal to manage users and database status.</p>
      <NuxtLink to="/admin/login" class="inline-block px-5 py-2.5 rounded-xl font-bold text-sm bg-amber-600 text-white">Go to Admin Sign In</NuxtLink>
    </div>

    <template v-else>
      <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Admin Panel</span>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Users &amp; XAMPP MySQL Database</h1>
        </div>
        <NuxtLink to="/admin/templates" class="px-4 py-2 rounded-xl text-sm font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
          &larr; Template UI Studio
        </NuxtLink>
      </div>

      <!-- Live XAMPP MySQL Health Card -->
      <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
          <div class="flex items-center gap-3">
            <span
              class="w-3 h-3 rounded-full"
              :class="dbStatus?.connected ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500'"
            />
            <div>
              <h2 class="font-extrabold text-slate-900 text-base">
                XAMPP MySQL Backend:
                <span :class="dbStatus?.connected ? 'text-emerald-700' : 'text-amber-700'">
                  {{ dbStatus?.connected ? 'Connected & Synced' : 'Fallback Mode (db.json)' }}
                </span>
              </h2>
              <p class="text-xs text-slate-500">
                Host: <code>{{ dbStatus?.host || '127.0.0.1' }}:{{ dbStatus?.port || 3306 }}</code> &bull;
                Database: <code>{{ dbStatus?.database || 'dg_invitation' }}</code>
              </p>
            </div>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <a
              href="/api/admin/backup"
              download
              class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100"
            >
              Download DB Backup (.json)
            </a>
            <button
              type="button"
              :disabled="loadingUsers"
              class="px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-50"
              @click="loadAll"
            >
              {{ loadingUsers ? 'Refreshing...' : 'Refresh Status' }}
            </button>
          </div>
        </div>

        <div v-if="dbStatus?.connected && dbStatus.tables" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <div v-for="(count, tableName) in dbStatus.tables" :key="tableName" class="rounded-xl bg-slate-50 border border-slate-100 p-3">
            <div class="text-[11px] font-bold uppercase text-slate-500">{{ tableName }}</div>
            <div class="text-xl font-extrabold text-slate-900">{{ count }} {{ Number(count) === 1 ? 'row' : 'rows' }}</div>
          </div>
        </div>
        <p v-else-if="dbStatus?.error" class="text-xs text-amber-700 bg-amber-50 px-3 py-2 rounded-lg">
          {{ dbStatus.error }}
        </p>
      </div>

      <p v-if="toast" class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="mb-4 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
        {{ errorMsg }}
      </p>

      <!-- Role Filter & Search Bar -->
      <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
          <button
            type="button"
            class="px-4 py-2 rounded-full text-xs font-bold border transition"
            :class="roleFilter === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
            @click="roleFilter = 'all'"
          >
            All Roles ({{ users.length }})
          </button>
          <button
            type="button"
            class="px-4 py-2 rounded-full text-xs font-bold border transition"
            :class="roleFilter === 'admin' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-amber-800 border-amber-200 hover:bg-amber-50'"
            @click="roleFilter = 'admin'"
          >
            Admins Only ({{ adminUsers.length }})
          </button>
          <button
            type="button"
            class="px-4 py-2 rounded-full text-xs font-bold border transition"
            :class="roleFilter === 'user' ? 'bg-blue-700 text-white border-blue-700' : 'bg-white text-blue-800 border-blue-200 hover:bg-blue-50'"
            @click="roleFilter = 'user'"
          >
            Customers / Users ({{ customerUsers.length }})
          </button>
        </div>
        <input
          v-model="userSearch"
          type="text"
          placeholder="Search name, email, or phone..."
          class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-amber-500"
        />
      </div>

      <div class="space-y-6">
        <!-- ROLE SECTION 1: ADMINISTRATORS (ADMIN) -->
        <div
          v-if="roleFilter === 'all' || roleFilter === 'admin'"
          class="bg-white rounded-2xl border-2 border-amber-200 overflow-hidden shadow-sm"
        >
          <div class="px-5 py-4 bg-amber-50/70 border-b border-amber-200/70 flex items-center justify-between gap-2">
            <div>
              <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Role: System Administrators</div>
              <h2 class="font-extrabold text-slate-900">Admins &amp; Staff ({{ adminUsers.length }})</h2>
            </div>
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-900">
              FULL ACCESS
            </span>
          </div>

          <div v-if="!adminUsers.length" class="p-6 text-center text-xs text-slate-500">
            No administrators match your search.
          </div>

          <template v-else>
            <!-- Mobile Card List (Zero Horizontal Scroll) -->
            <div class="md:hidden divide-y divide-amber-100">
              <div v-for="u in adminUsers" :key="`ma-${u.id}`" class="p-4 space-y-2.5 text-xs">
                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <div class="font-bold text-slate-900 truncate">{{ u.name }}</div>
                    <div class="text-slate-500 truncate">{{ u.email }}</div>
                    <div v-if="u.phone" class="text-slate-500">{{ u.phone }}</div>
                  </div>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 shrink-0">ADMIN</span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-600">
                  <span>Events: <strong class="text-slate-900">{{ u.eventsCount }}</strong></span>
                  <span v-if="u.id === user.id" class="text-amber-700 font-bold">Current Admin</span>
                </div>
                <div v-if="u.id !== user.id" class="grid grid-cols-2 gap-2 pt-1">
                  <button
                    type="button"
                    :disabled="busyUserId === u.id"
                    class="py-2 rounded-xl font-bold bg-slate-100 text-slate-700 disabled:opacity-50"
                    @click="toggleRole(u)"
                  >
                    {{ busyUserId === u.id ? '...' : 'Demote to User' }}
                  </button>
                  <button
                    type="button"
                    :disabled="busyUserId === u.id"
                    class="py-2 rounded-xl font-bold bg-red-50 text-red-700 disabled:opacity-50"
                    @click="deleteUser(u)"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>

            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-amber-50/30 text-xs font-bold uppercase text-slate-500 border-b border-amber-100">
                  <th class="px-5 py-3">Admin Name &amp; Email</th>
                  <th class="px-5 py-3">Phone</th>
                  <th class="px-5 py-3">Role</th>
                  <th class="px-5 py-3">Events</th>
                  <th class="px-5 py-3 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-sm">
                <tr v-for="u in adminUsers" :key="u.id" class="hover:bg-amber-50/30">
                  <td class="px-5 py-3.5">
                    <div class="font-bold text-slate-900">{{ u.name }}</div>
                    <div class="text-xs text-slate-500">{{ u.email }}</div>
                  </td>
                  <td class="px-5 py-3.5 text-slate-600">{{ u.phone || '—' }}</td>
                  <td class="px-5 py-3.5">
                    <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800">
                      ADMIN
                    </span>
                  </td>
                  <td class="px-5 py-3.5 font-semibold text-slate-700">{{ u.eventsCount }}</td>
                  <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                    <button
                      v-if="u.id !== user.id"
                      type="button"
                      :disabled="busyUserId === u.id"
                      class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-50"
                      @click="toggleRole(u)"
                    >
                      {{ busyUserId === u.id ? '...' : 'Demote to User' }}
                    </button>
                    <button
                      v-if="u.id !== user.id"
                      type="button"
                      :disabled="busyUserId === u.id"
                      class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-700 hover:bg-red-100 disabled:opacity-50"
                      @click="deleteUser(u)"
                    >
                      Delete
                    </button>
                    <span v-else class="text-xs text-amber-700 font-bold">Current Admin</span>
                  </td>
                </tr>
              </tbody>
            </table>
            </div>
          </template>
        </div>

        <!-- ROLE SECTION 2: REGISTERED CUSTOMERS / HOSTS (USER) -->
        <div
          v-if="roleFilter === 'all' || roleFilter === 'user'"
          class="bg-white rounded-2xl border-2 border-blue-200/80 overflow-hidden shadow-sm"
        >
          <div class="px-5 py-4 bg-blue-50/60 border-b border-blue-200/70 flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="text-[10px] font-extrabold uppercase tracking-wider text-blue-700">Role: Registered Wedding Couples / Hosts</div>
              <h2 class="font-extrabold text-slate-900">Customers &amp; Users ({{ customerUsers.length }})</h2>
            </div>
            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-blue-100 text-blue-900">
              STANDARD USER
            </span>
          </div>

          <div v-if="!customerUsers.length" class="p-6 text-center text-xs text-slate-500">
            No customer accounts match your search.
          </div>

          <template v-else>
            <!-- Mobile Card List (Zero Horizontal Scroll) -->
            <div class="md:hidden divide-y divide-blue-100">
              <div v-for="u in customerUsers" :key="`mc-${u.id}`" class="p-4 space-y-2.5 text-xs">
                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <div class="font-bold text-slate-900 truncate">{{ u.name }}</div>
                    <div class="text-slate-500 truncate">{{ u.email }}</div>
                    <div v-if="u.phone" class="text-slate-500">{{ u.phone }}</div>
                  </div>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-blue-100 text-blue-800 shrink-0">USER</span>
                </div>
                <div class="text-[11px] text-slate-600">
                  Events Created: <strong class="text-slate-900">{{ u.eventsCount }}</strong>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1">
                  <button
                    type="button"
                    :disabled="busyUserId === u.id"
                    class="py-2 rounded-xl font-bold bg-amber-50 text-amber-800 border border-amber-200 disabled:opacity-50"
                    @click="toggleRole(u)"
                  >
                    {{ busyUserId === u.id ? '...' : 'Promote to Admin' }}
                  </button>
                  <button
                    type="button"
                    :disabled="busyUserId === u.id"
                    class="py-2 rounded-xl font-bold bg-red-50 text-red-700 disabled:opacity-50"
                    @click="deleteUser(u)"
                  >
                    Delete
                  </button>
                </div>
              </div>
            </div>

            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-blue-50/25 text-xs font-bold uppercase text-slate-500 border-b border-blue-100">
                    <th class="px-5 py-3">Customer Name &amp; Email</th>
                    <th class="px-5 py-3">Phone</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Events</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                  <tr v-for="u in customerUsers" :key="u.id" class="hover:bg-blue-50/25">
                    <td class="px-5 py-3.5">
                      <div class="font-bold text-slate-900">{{ u.name }}</div>
                      <div class="text-xs text-slate-500">{{ u.email }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-slate-600">{{ u.phone || '—' }}</td>
                    <td class="px-5 py-3.5">
                      <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-100 text-blue-800">
                        USER
                      </span>
                    </td>
                    <td class="px-5 py-3.5 font-semibold text-slate-700">{{ u.eventsCount }}</td>
                    <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                      <button
                        type="button"
                        :disabled="busyUserId === u.id"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 disabled:opacity-50"
                        @click="toggleRole(u)"
                      >
                        {{ busyUserId === u.id ? '...' : 'Promote to Admin' }}
                      </button>
                      <button
                        type="button"
                        :disabled="busyUserId === u.id"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-700 hover:bg-red-100 disabled:opacity-50"
                        @click="deleteUser(u)"
                      >
                        Delete
                      </button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </template>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import type { User } from '~/types/invitation'

type AdminUserRow = User & { eventsCount: number }
interface DbStatus {
  connected: boolean
  host: string
  port: number
  database: string
  error?: string | null
  tables?: Record<string, number>
}

const { user, fetchUser } = useAuth()
useHead({ title: 'Users & MySQL — Admin | DG Invitation' })
await fetchUser()

const users = ref<AdminUserRow[]>([])
const roleFilter = ref<'all' | 'admin' | 'user'>('all')
const userSearch = ref('')
const dbStatus = ref<DbStatus | null>(null)
const loadingUsers = ref(false)
const busyUserId = ref<string | null>(null)
const toast = ref('')
const errorMsg = ref('')

const filteredUsers = computed(() => {
  const q = userSearch.value.trim().toLowerCase()
  if (!q) return users.value
  return users.value.filter(u =>
    (u.name || '').toLowerCase().includes(q) ||
    (u.email || '').toLowerCase().includes(q) ||
    (u.phone || '').toLowerCase().includes(q)
  )
})

const adminUsers = computed(() => filteredUsers.value.filter(u => u.role === 'admin'))
const customerUsers = computed(() => filteredUsers.value.filter(u => u.role !== 'admin'))

async function loadAll() {
  loadingUsers.value = true
  errorMsg.value = ''
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const [uRes, dbRes] = await Promise.all([
      $fetch<{ users: AdminUserRow[] }>('/api/admin/users', { headers }),
      $fetch<DbStatus>('/api/admin/db-status', { headers })
    ])
    users.value = uRes.users
    dbStatus.value = dbRes
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Failed to load admin data.'
  } finally {
    loadingUsers.value = false
  }
}

async function toggleRole(u: AdminUserRow) {
  const nextRole = u.role === 'admin' ? 'user' : 'admin'
  const msg = nextRole === 'admin'
    ? `Promote "${u.name}" (${u.email}) to FULL ADMIN?`
    : `Demote "${u.name}" (${u.email}) back to standard USER?`
  if (!confirm(msg)) return

  busyUserId.value = u.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/users/${u.id}`, {
      method: 'PUT',
      body: { role: nextRole }
    })
    toast.value = `Updated ${u.name} to ${nextRole.toUpperCase()}.`
    await loadAll()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Failed to update role.'
  } finally {
    busyUserId.value = null
  }
}

async function deleteUser(u: AdminUserRow) {
  if (!confirm(`Delete user "${u.name}" and all their events/guests?`)) return
  busyUserId.value = u.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/users/${u.id}`, { method: 'DELETE' })
    toast.value = `Deleted user ${u.name}.`
    await loadAll()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Failed to delete user.'
  } finally {
    busyUserId.value = null
  }
}

if (user.value?.role === 'admin') {
  await loadAll()
}
</script>
