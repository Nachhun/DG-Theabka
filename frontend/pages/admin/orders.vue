<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Auth Guard -->
    <div v-if="!user || user.role !== 'admin'" class="bg-white rounded-3xl border border-slate-200 p-10 text-center max-w-lg mx-auto">
      <h1 class="text-xl font-extrabold text-slate-900 mb-2">Admin Access Required</h1>
      <p class="text-sm text-slate-500 mb-5">Please sign in with an administrator account to review KHQR payment orders.</p>
      <NuxtLink to="/login" class="inline-block px-5 py-2.5 rounded-xl bg-blue-700 text-white text-sm font-bold">
        Go to Sign In
      </NuxtLink>
    </div>

    <div v-else class="space-y-6">
      <!-- Page Header -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Admin Finance &amp; Approvals</div>
          <h1 class="text-2xl font-extrabold text-slate-900">KHQR Payment Orders &amp; Revenue</h1>
        </div>
        <button
          type="button"
          :disabled="loading"
          class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          @click="loadOrders"
        >
          {{ loading ? 'Refreshing...' : 'Refresh Orders' }}
        </button>
      </div>

      <!-- Revenue & Order Funnel KPIs -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-amber-200 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase text-amber-800">Total Revenue (Paid)</div>
          <div class="text-2xl font-extrabold text-[#9a6c0f] mt-1">${{ summary.totalRevenueUsd.toFixed(2) }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase text-slate-500">Pending Review</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ summary.pendingCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase text-slate-500">Approved (Paid)</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ summary.paidCount }}</div>
        </div>
        <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
          <div class="text-[11px] font-bold uppercase text-slate-500">Rejected</div>
          <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ summary.rejectedCount }}</div>
        </div>
      </div>

      <!-- Status Filter Pills -->
      <div class="flex flex-wrap items-center gap-2">
        <button
          v-for="tab in statusTabs"
          :key="tab.value"
          type="button"
          class="px-4 py-2 rounded-full text-xs font-bold border transition"
          :class="activeStatus === tab.value
            ? 'bg-slate-900 text-white border-slate-900'
            : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
          @click="activeStatus = tab.value; loadOrders()"
        >
          {{ tab.label }}
        </button>
      </div>

      <p v-if="toast" class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
        {{ errorMsg }}
      </p>

      <!-- Orders Table -->
      <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div v-if="loading && !orders.length" class="p-10 text-center text-sm text-slate-500">
          Loading KHQR payment orders...
        </div>
        <div v-else-if="!orders.length" class="p-12 text-center space-y-2">
          <div class="text-base font-extrabold text-slate-800">No orders found</div>
          <p class="text-xs text-slate-500">When customers submit KHQR payment slips from /me, they will appear here for 1-click approval.</p>
        </div>
        <!-- Mobile Card List (Zero Horizontal Scroll!) -->
        <div v-else class="md:hidden divide-y divide-slate-100">
          <div v-for="ord in orders" :key="`mo-${ord.id}`" class="p-4 space-y-3 text-xs">
            <div class="flex items-center justify-between gap-2">
              <span class="font-mono font-extrabold text-slate-900">{{ ord.orderCode }}</span>
              <span
                class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                :class="ord.status === 'paid'
                  ? 'bg-emerald-100 text-emerald-800'
                  : ord.status === 'rejected'
                    ? 'bg-rose-100 text-rose-800'
                    : 'bg-amber-100 text-amber-800'"
              >
                {{ ord.status }}
              </span>
            </div>

            <div class="flex items-start justify-between gap-3">
              <div class="space-y-0.5 min-w-0">
                <div class="font-extrabold text-slate-900 kh-text">{{ ord.eventTitle }}</div>
                <div class="text-slate-600">{{ ord.userName }} &bull; {{ ord.userPhone || ord.userEmail }}</div>
                <div class="pt-1">
                  <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold uppercase text-[10px]">
                    {{ ord.planCode }}
                  </span>
                  <span class="ml-1.5 font-extrabold text-sm text-[#9a6c0f]">${{ ord.amountUsd.toFixed(2) }}</span>
                </div>
              </div>
              <button
                v-if="ord.paymentSlipUrl"
                type="button"
                class="w-16 h-16 rounded-xl overflow-hidden border-2 border-amber-300 shrink-0 shadow-xs"
                @click="previewSlip = ord.paymentSlipUrl"
              >
                <img :src="ord.paymentSlipUrl" alt="Bank Slip" class="w-full h-full object-cover" />
              </button>
            </div>

            <div v-if="ord.status === 'pending'" class="grid grid-cols-2 gap-2 pt-1">
              <button
                type="button"
                :disabled="busyId === ord.id"
                class="py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 text-white disabled:opacity-50"
                @click="approveOrder(ord)"
              >
                {{ busyId === ord.id ? '...' : 'Approve & Unlock' }}
              </button>
              <button
                type="button"
                :disabled="busyId === ord.id"
                class="py-2.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 disabled:opacity-50"
                @click="rejectOrder(ord)"
              >
                Reject
              </button>
            </div>
            <div v-else class="text-[11px] text-slate-500">
              {{ ord.adminNote || 'Processed' }} <span v-if="ord.approvedBy">by {{ ord.approvedBy }}</span>
            </div>
          </div>
        </div>

        <!-- Desktop Table View -->
        <div v-if="orders.length" class="hidden md:block overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-[11px] font-bold uppercase text-slate-500 border-b border-slate-200">
                <th class="px-4 py-3">Order &amp; Status</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Event &amp; Plan</th>
                <th class="px-4 py-3">Bank Slip</th>
                <th class="px-4 py-3 text-right">Approval Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
              <tr v-for="ord in orders" :key="ord.id" class="hover:bg-slate-50/70">
                <td class="px-4 py-3.5 space-y-1">
                  <div class="font-mono font-extrabold text-slate-900">{{ ord.orderCode }}</div>
                  <span
                    class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                    :class="ord.status === 'paid'
                      ? 'bg-emerald-100 text-emerald-800'
                      : ord.status === 'rejected'
                        ? 'bg-rose-100 text-rose-800'
                        : 'bg-amber-100 text-amber-800'"
                  >
                    {{ ord.status }}
                  </span>
                  <div class="text-[10px] text-slate-400">{{ formatDate(ord.createdAt) }}</div>
                </td>

                <td class="px-4 py-3.5 space-y-0.5">
                  <div class="font-bold text-slate-900">{{ ord.userName }}</div>
                  <div class="text-slate-500">{{ ord.userEmail }}</div>
                  <div v-if="ord.userPhone" class="text-slate-500">{{ ord.userPhone }}</div>
                </td>

                <td class="px-4 py-3.5 space-y-0.5">
                  <div class="font-bold text-slate-900 kh-text">{{ ord.eventTitle }}</div>
                  <div>
                    <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold uppercase text-[10px]">
                      {{ ord.planCode }}
                    </span>
                    <span class="ml-1.5 font-extrabold text-sm text-[#9a6c0f]">${{ ord.amountUsd.toFixed(2) }}</span>
                  </div>
                  <div class="text-[11px] text-slate-500">
                    {{ ord.paymentMethod.replace('_', ' ') }}
                    <span v-if="ord.transactionRef"> &bull; Ref: {{ ord.transactionRef }}</span>
                  </div>
                </td>

                <td class="px-4 py-3.5">
                  <button
                    v-if="ord.paymentSlipUrl"
                    type="button"
                    class="group relative w-16 h-16 rounded-xl overflow-hidden border-2 border-slate-200 hover:border-amber-500 transition shadow-xs"
                    @click="previewSlip = ord.paymentSlipUrl"
                  >
                    <img :src="ord.paymentSlipUrl" alt="Bank Slip" class="w-full h-full object-cover" />
                    <span class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-[10px] font-bold text-white transition">
                      Zoom
                    </span>
                  </button>
                  <span v-else class="text-slate-400">No slip</span>
                </td>

                <td class="px-4 py-3.5 text-right space-y-1.5">
                  <div v-if="ord.status === 'pending'" class="inline-flex items-center gap-1.5">
                    <button
                      type="button"
                      :disabled="busyId === ord.id"
                      class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 shadow-xs"
                      @click="approveOrder(ord)"
                    >
                      {{ busyId === ord.id ? '...' : 'Approve & Unlock' }}
                    </button>
                    <button
                      type="button"
                      :disabled="busyId === ord.id"
                      class="px-3 py-2 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 disabled:opacity-50"
                      @click="rejectOrder(ord)"
                    >
                      Reject
                    </button>
                  </div>
                  <div v-else class="text-[11px] text-slate-500">
                    <div class="font-semibold">{{ ord.adminNote || 'Processed' }}</div>
                    <div v-if="ord.approvedBy" class="text-[10px] text-slate-400">by {{ ord.approvedBy }}</div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Slip Zoom Lightbox -->
    <Teleport to="body">
      <div
        v-if="previewSlip"
        class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
        @click.self="previewSlip = ''"
      >
        <div class="relative max-w-xl w-full bg-white p-3 rounded-2xl shadow-2xl">
          <button
            type="button"
            class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center shadow"
            @click="previewSlip = ''"
          >
            &times;
          </button>
          <img :src="previewSlip" alt="KHQR Payment Slip" class="w-full max-h-[80vh] object-contain rounded-xl" />
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
const { user, fetchUser } = useAuth()
await fetchUser()

const orders = ref<any[]>([])
const summary = ref({
  totalOrders: 0,
  pendingCount: 0,
  paidCount: 0,
  rejectedCount: 0,
  totalRevenueUsd: 0
})
const activeStatus = ref('all')
const loading = ref(false)
const busyId = ref<number | null>(null)
const toast = ref('')
const errorMsg = ref('')
const previewSlip = ref('')

const statusTabs = [
  { value: 'all', label: 'All Orders' },
  { value: 'pending', label: 'Pending Review' },
  { value: 'paid', label: 'Approved (Paid)' },
  { value: 'rejected', label: 'Rejected' }
]

async function loadOrders() {
  if (!user.value || user.value.role !== 'admin') return
  loading.value = true
  errorMsg.value = ''
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const q = activeStatus.value !== 'all' ? `?status=${activeStatus.value}` : ''
    const res = await $fetch<{ orders: any[]; summary: any }>(`/api/admin/orders${q}`, { headers })
    orders.value = res.orders || []
    if (res.summary) summary.value = res.summary
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to load orders.'
  } finally {
    loading.value = false
  }
}

async function approveOrder(ord: any) {
  if (!confirm(`Approve ${ord.orderCode} ($${ord.amountUsd.toFixed(2)}) and unlock "${ord.eventTitle}"?`)) return
  busyId.value = ord.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/orders/${ord.id}/approve`, {
      method: 'POST',
      body: { adminNote: 'KHQR payment verified & invitation unlocked.' }
    })
    toast.value = `Approved ${ord.orderCode}! Invitation is now unlocked.`
    await loadOrders()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to approve order.'
  } finally {
    busyId.value = null
  }
}

async function rejectOrder(ord: any) {
  const reason = prompt(`Enter rejection reason for ${ord.orderCode}:`, 'Payment amount does not match or slip unclear')
  if (!reason || reason.trim().length < 3) return
  busyId.value = ord.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/orders/${ord.id}/reject`, {
      method: 'POST',
      body: { adminNote: reason.trim() }
    })
    toast.value = `Order ${ord.orderCode} rejected.`
    await loadOrders()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to reject order.'
  } finally {
    busyId.value = null
  }
}

function formatDate(iso?: string) {
  if (!iso) return ''
  return iso.replace('T', ' ').slice(0, 16)
}

await loadOrders()
</script>
