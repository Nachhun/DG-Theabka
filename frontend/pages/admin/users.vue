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
          <div class="flex items-center gap-2">
            <a
              href="/api/admin/backup"
              class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100"
            >
              Download DB Backup (.json)
            </a>
            <button
              type="button"
              class="px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200"
              @click="loadAll"
            >
              Refresh Status
            </button>
          </div>
        </div>

        <div v-if="dbStatus?.connected && dbStatus.tables" class="grid grid-cols-2 sm:grid-cols-5 gap-3">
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

      <!-- Users Table -->
      <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="font-extrabold text-slate-900">Registered Users ({{ users.length }})</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-xs font-bold uppercase text-slate-500 border-b border-slate-200">
                <th class="px-5 py-3">Name &amp; Email</th>
                <th class="px-5 py-3">Phone</th>
                <th class="px-5 py-3">Role</th>
                <th class="px-5 py-3">Events</th>
                <th class="px-5 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
              <tr v-for="u in users" :key="u.id" class="hover:bg-slate-50/60">
                <td class="px-5 py-3.5">
                  <div class="font-bold text-slate-900">{{ u.name }}</div>
                  <div class="text-xs text-slate-500">{{ u.email }}</div>
                </td>
                <td class="px-5 py-3.5 text-slate-600">{{ u.phone || '—' }}</td>
                <td class="px-5 py-3.5">
                  <span
                    class="px-2.5 py-1 rounded-full text-xs font-bold"
                    :class="u.role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'"
                  >
                    {{ u.role.toUpperCase() }}
                  </span>
                </td>
                <td class="px-5 py-3.5 font-semibold text-slate-700">{{ u.eventsCount }}</td>
                <td class="px-5 py-3.5 text-right space-x-2">
                  <button
                    v-if="u.id !== user.id"
                    type="button"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200"
                    @click="toggleRole(u)"
                  >
                    Make {{ u.role === 'admin' ? 'User' : 'Admin' }}
                  </button>
                  <button
                    v-if="u.id !== user.id"
                    type="button"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-700 hover:bg-red-100"
                    @click="deleteUser(u)"
                  >
                    Delete
                  </button>
                  <span v-else class="text-xs text-slate-400 font-semibold">Current Admin</span>
                </td>
              </tr>
            </tbody>
          </table>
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
const dbStatus = ref<DbStatus | null>(null)
const toast = ref('')
const errorMsg = ref('')

async function loadAll() {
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
    errorMsg.value = err?.data?.statusMessage || 'Failed to load admin data.'
  }
}

async function toggleRole(u: AdminUserRow) {
  toast.value = ''
  errorMsg.value = ''
  const nextRole = u.role === 'admin' ? 'user' : 'admin'
  try {
    await $fetch(`/api/admin/users/${u.id}`, {
      method: 'PUT',
      body: { role: nextRole }
    })
    toast.value = `Updated ${u.name} to ${nextRole.toUpperCase()}.`
    await loadAll()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to update role.'
  }
}

async function deleteUser(u: AdminUserRow) {
  if (!confirm(`Delete user "${u.name}" and all their events/guests?`)) return
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/users/${u.id}`, { method: 'DELETE' })
    toast.value = `Deleted user ${u.name}.`
    await loadAll()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to delete user.'
  }
}

if (user.value?.role === 'admin') {
  await loadAll()
}
</script>
