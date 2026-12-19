<template>
  <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <div v-if="!user" class="max-w-lg mx-auto bg-white rounded-3xl border border-slate-200 p-8 text-center shadow-sm">
      <h1 class="text-2xl font-extrabold text-slate-900 mb-2">Sign In Required</h1>
      <p class="text-sm text-slate-500 mb-5">Please sign in to access Event-Day Guest Check-In.</p>
      <NuxtLink to="/login" class="inline-block px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800">
        Sign In
      </NuxtLink>
    </div>

    <template v-else>
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
      <div>
        <NuxtLink :to="`/dashboard/events/${eventId}/guests`" class="text-xs font-bold text-blue-700 hover:underline">
          &larr; Back to Guest List
        </NuxtLink>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
          Event-Day Guest Check-In
        </h1>
        <p v-if="eventData" class="text-sm text-slate-500 kh-text">{{ eventData.title }} &bull; {{ eventData.venueName }}</p>
      </div>
      <div class="flex items-center gap-3">
        <button
          type="button"
          class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 shadow-sm"
          @click="exportAttendanceCsv"
        >
          Export Attendance &amp; Wishes (.csv)
        </button>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl px-5 py-3 text-center">
          <div class="text-xs font-bold uppercase text-emerald-700">Checked In</div>
          <div class="text-2xl font-extrabold text-emerald-800">{{ checkedInCount }} / {{ guests.length }}</div>
        </div>
      </div>
    </div>

    <!-- Scan / Token Input Box -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
      <h2 class="font-extrabold text-slate-900 mb-1">Verify Guest QR Link or Token</h2>
      <p class="text-xs text-slate-500 mb-4">Scan a guest QR code (or paste their personalized invite URL / token) to verify VIP status and seats.</p>

      <form class="flex flex-col sm:flex-row gap-3" @submit.prevent="submitCheckIn(tokenInput)">
        <input
          v-model="tokenInput"
          type="text"
          placeholder="Paste QR URL or token (e.g. sokhdara01)"
          class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
        />
        <button
          type="submit"
          :disabled="submitting"
          class="px-6 py-3 rounded-xl font-bold text-sm bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50"
        >
          {{ submitting ? 'Verifying...' : 'Check In Guest' }}
        </button>
      </form>

      <!-- Live Verification Banner -->
      <div
        v-if="lastResult"
        class="mt-4 rounded-2xl p-4 border flex flex-wrap items-center justify-between gap-3"
        :class="lastResult.alreadyCheckedIn ? 'bg-amber-50 border-amber-200' : 'bg-emerald-50 border-emerald-200'"
      >
        <div>
          <div class="text-xs font-extrabold uppercase" :class="lastResult.alreadyCheckedIn ? 'text-amber-800' : 'text-emerald-800'">
            {{ lastResult.alreadyCheckedIn ? 'Already Checked In' : 'Check-In Confirmed!' }}
          </div>
          <div class="text-lg font-extrabold text-slate-900 kh-text">
            {{ lastResult.guest.prefix }} {{ lastResult.guest.fullName }}
          </div>
          <div class="text-xs text-slate-600">
            Group: <strong>{{ lastResult.guest.groupName }}</strong> &bull;
            Allowed Pax: <strong>{{ lastResult.guest.maxPax }}</strong> &bull;
            RSVP: <strong>{{ lastResult.guest.rsvp?.attendance || 'No RSVP' }}</strong>
          </div>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-white border border-slate-200 text-slate-700">
          Token: {{ lastResult.guest.inviteToken }}
        </span>
      </div>

      <p v-if="errorMsg" class="mt-3 text-xs font-semibold text-red-700 bg-red-50 px-3.5 py-2.5 rounded-xl">
        {{ errorMsg }}
      </p>
    </div>

    <!-- Quick Manual Check-In List -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
      <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-extrabold text-slate-900">Guest Reception List</h2>
        <input
          v-model="search"
          type="text"
          placeholder="Search guest name..."
          class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-56"
        />
      </div>

      <div class="divide-y divide-slate-100">
        <div
          v-for="g in filteredGuests"
          :key="g.id"
          class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3"
        >
          <div>
            <div class="font-bold text-slate-900 kh-text">{{ g.prefix }} {{ g.fullName }}</div>
            <div class="text-xs text-slate-500">
              {{ g.groupName }} &bull; {{ g.maxPax }} Pax &bull; Token: <code>{{ g.inviteToken }}</code>
            </div>
          </div>
          <div>
            <span
              v-if="g.checkedInAt"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800"
            >
              &#10003; Checked In
            </span>
            <button
              v-else
              type="button"
              class="px-4 py-1.5 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800"
              @click="submitCheckIn(g.inviteToken)"
            >
              Mark Arrived
            </button>
          </div>
        </div>
      </div>
    </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import type { InvitationEvent, Guest } from '~/types/invitation'

const route = useRoute()
const eventId = String(route.params.id)
useHead({ title: 'Event-Day Check-In — DG Invitation' })
const { user, fetchUser } = useAuth()
await fetchUser()

const eventData = ref<InvitationEvent | null>(null)
const guests = ref<Guest[]>([])
const tokenInput = ref('')
const search = ref('')
const submitting = ref(false)
const errorMsg = ref('')
const lastResult = ref<{ guest: Guest; alreadyCheckedIn: boolean } | null>(null)

async function loadEvent() {
  if (!user.value) return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{ event: InvitationEvent; guests: Guest[] }>(`/api/events/${eventId}`, { headers })
    eventData.value = res.event
    guests.value = res.guests
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Could not load event guests.'
  }
}

await loadEvent()

const checkedInCount = computed(() => guests.value.filter(g => Boolean(g.checkedInAt)).length)
const filteredGuests = computed(() => {
  const q = search.value.trim().toLowerCase()
  if (!q) return guests.value
  return guests.value.filter(g =>
    `${g.prefix} ${g.fullName}`.toLowerCase().includes(q) || g.inviteToken.toLowerCase().includes(q)
  )
})

async function submitCheckIn(raw: string) {
  if (!raw.trim()) return
  submitting.value = true
  errorMsg.value = ''
  try {
    const res = await $fetch<{ guest: Guest; alreadyCheckedIn: boolean }>(`/api/events/${eventId}/guests/checkin`, {
      method: 'POST',
      body: { token: raw }
    })
    lastResult.value = res
    tokenInput.value = ''
    const idx = guests.value.findIndex(g => g.id === res.guest.id)
    if (idx !== -1) guests.value[idx] = res.guest
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Check-in failed.'
  } finally {
    submitting.value = false
  }
}

function exportAttendanceCsv() {
  const esc = (v: unknown) => `"${String(v ?? '').replaceAll('"', '""')}"`
  const header = ['Prefix', 'Full Name', 'Group', 'Phone', 'Max Pax', 'RSVP Status', 'RSVP Guests', 'Checked In', 'Checked In At', 'Congratulatory Wish']
  const rows = guests.value.map(g => [
    g.prefix,
    g.fullName,
    g.groupName,
    g.phone || '',
    g.maxPax,
    g.rsvp?.attendance || 'pending',
    g.rsvp?.guestsCount ?? 0,
    g.checkedInAt ? 'Yes' : 'No',
    g.checkedInAt || '',
    g.rsvp?.wishMessage || ''
  ].map(esc).join(','))
  const csv = '\uFEFF' + [header.map(esc).join(','), ...rows].join('\r\n')
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = `reception-attendance-${eventData.value?.slug || eventId}.csv`
  document.body.appendChild(a)
  a.click()
  document.body.removeChild(a)
  URL.revokeObjectURL(url)
}
</script>
