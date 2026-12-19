<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Loading Auth -->
    <div v-if="!loaded" class="py-20 text-center text-sm font-semibold text-slate-500">
      Loading workspace...
    </div>

    <!-- Unauthenticated Prompt -->
    <div
      v-else-if="!user"
      class="max-w-xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 text-center shadow-sm"
    >
      <h1 class="text-2xl font-extrabold text-slate-900 mb-2">Sign In Required</h1>
      <p class="text-sm text-slate-600 mb-6 kh-text">
        សូមចូលគណនី ដើម្បីគ្រប់គ្រងបញ្ជីភ្ញៀវ និងផ្ញើធៀបអញ្ជើញផ្ទាល់ខ្លួន។
      </p>
      <div class="flex items-center justify-center gap-3">
        <NuxtLink
          to="/login"
          class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800"
        >
          Sign In
        </NuxtLink>
        <NuxtLink
          to="/register"
          class="px-5 py-2.5 rounded-xl text-sm font-bold border border-slate-300 text-slate-700 hover:bg-slate-100"
        >
          Join Free
        </NuxtLink>
      </div>
    </div>

    <!-- Error / Not Found State -->
    <div
      v-else-if="loadError"
      class="max-w-xl mx-auto bg-red-50 border border-red-200 rounded-2xl p-6 text-center"
    >
      <h2 class="text-lg font-extrabold text-red-900 mb-1">Could Not Load Event</h2>
      <p class="text-sm text-red-700 mb-4">{{ loadError }}</p>
      <NuxtLink
        to="/dashboard"
        class="inline-block px-4 py-2 rounded-xl text-sm font-bold bg-white border border-red-200 text-red-800 hover:bg-red-100"
      >
        &larr; Back to My Events
      </NuxtLink>
    </div>

    <!-- Main Guests & Self-by-Self Sending Dashboard -->
    <template v-else-if="event">
      <!-- Breadcrumb & Header -->
      <div class="mb-6">
        <NuxtLink
          to="/dashboard"
          class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 hover:underline mb-2"
        >
          &larr; Back to My Events
        </NuxtLink>

        <div class="flex flex-wrap items-start justify-between gap-4">
          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1">
              <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">
                {{ event.eventType }}
              </span>
              <span
                v-if="template"
                class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/70"
              >
                <span
                  class="w-2.5 h-2.5 rounded-full border border-black/10"
                  :style="{ backgroundColor: template.uiConfig.colors.primary }"
                />
                {{ template.name }}
              </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 kh-text">
              {{ event.title }}
            </h1>
            <p class="text-sm text-slate-500 kh-text mt-0.5">
              {{ event.hostLine }} &bull; {{ event.venueName || 'Venue TBD' }}
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2.5">
            <NuxtLink
              :to="`/dashboard/events/${event.id}/checkin`"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100 transition"
            >
              Event-Day Check-In
            </NuxtLink>
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 transition"
              @click="copyPublicEventLink"
            >
              Copy Event Link
            </button>
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-blue-200 bg-blue-50 text-blue-800 hover:bg-blue-100 transition"
              @click="openEventPosterModal"
            >
              Event QR Poster
            </button>
            <a
              :href="`/i/${event.slug}?preview=1`"
              target="_blank"
              rel="noopener"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 transition"
            >
              Open Public Card
            </a>
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 transition"
              @click="openBulkImportModal"
            >
              Bulk Import CSV
            </button>
            <button
              type="button"
              :disabled="guests.length === 0"
              class="px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-50 transition"
              @click="exportGuestsCsv"
            >
              Export CSV
            </button>
            <button
              type="button"
              class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
              @click="openCreateGuestModal"
            >
              <span class="text-base leading-none">+</span>
              <span>Add Guest</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Toast Notification -->
      <div
        v-if="toast"
        class="mb-5 px-4 py-3 rounded-xl border text-sm font-semibold flex items-center justify-between gap-3 shadow-sm"
        :class="toastType === 'error'
          ? 'bg-red-50 border-red-200 text-red-800'
          : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
      >
        <span class="kh-text">{{ toast }}</span>
        <button type="button" class="text-xs font-bold opacity-70 hover:opacity-100" @click="toast = ''">
          Dismiss
        </button>
      </div>

      <!-- Top KPI Bar -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Guests</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ kpis.total }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Not Sent</div>
          <div class="text-2xl font-extrabold text-slate-600 mt-1">{{ kpis.notSent }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-blue-100 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-blue-700">Sent</div>
          <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ kpis.sent }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-100 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-amber-700">Opened</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ kpis.opened }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-100 p-4 col-span-2 sm:col-span-1">
          <div class="text-xs font-bold uppercase tracking-wide text-emerald-700">Attending</div>
          <div class="flex items-baseline gap-2 mt-1">
            <span class="text-2xl font-extrabold text-emerald-600">{{ kpis.attending }}</span>
            <span v-if="kpis.attendingPax > 0" class="text-xs font-bold text-emerald-700/80">
              ({{ kpis.attendingPax }} pax)
            </span>
          </div>
        </div>
      </div>

      <!-- View Tabs: Guest List vs Wishes & RSVP Wall -->
      <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="inline-flex rounded-xl bg-slate-100 p-1">
          <button
            type="button"
            class="px-4 py-2 rounded-lg text-xs font-extrabold transition"
            :class="activeSubTab === 'guests' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
            @click="activeSubTab = 'guests'"
          >
            Guest List ({{ guests.length }})
          </button>
          <button
            type="button"
            class="px-4 py-2 rounded-lg text-xs font-extrabold transition"
            :class="activeSubTab === 'wishes' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
            @click="activeSubTab = 'wishes'"
          >
            Wishes &amp; RSVPs ({{ guestWishes.length }})
          </button>
        </div>
        <div v-if="kpis.attendingPax > 0" class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3.5 py-1.5 rounded-full">
          Confirmed Banquet Headcount: {{ kpis.attendingPax }} Guest(s)
        </div>
      </div>

      <!-- Wishes & RSVP Wall View -->
      <div v-if="activeSubTab === 'wishes'" class="mb-6">
        <div v-if="guestWishes.length === 0" class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
          <p class="text-sm font-bold text-slate-700 kh-text">មិនទាន់មានការឆ្លើយតប ឬពាក្យជូនពរនៅឡើយទេ</p>
          <p class="text-xs text-slate-500 mt-1">When guests submit their RSVP or congratulatory wishes on their invitation card, they appear here live.</p>
        </div>
        <div v-else class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div
            v-for="g in guestWishes"
            :key="g.id"
            class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-3"
          >
            <div>
              <div class="flex items-start justify-between gap-2 mb-2">
                <div class="font-extrabold text-slate-900 kh-text">{{ g.prefix }} {{ g.fullName }}</div>
                <span
                  class="px-2.5 py-0.5 rounded-full text-[11px] font-bold shrink-0"
                  :class="g.rsvp?.attendance === 'attending' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'"
                >
                  {{ g.rsvp?.attendance === 'attending' ? `Attending (${g.rsvp.guestsCount} pax)` : 'Declined' }}
                </span>
              </div>
              <p class="text-xs text-slate-700 leading-relaxed kh-text bg-amber-50/70 border border-amber-100 rounded-xl p-3">
                {{ g.rsvp?.wishMessage || 'No written wish message provided.' }}
              </p>
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-400">
              <span>{{ g.groupName }}</span>
              <span>{{ g.rsvp?.respondedAt ? g.rsvp.respondedAt.slice(0, 10) : '' }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Collapsible Simple Invitation Message Picker (Zero Code Placeholders!) -->
      <div v-if="activeSubTab === 'guests'" class="bg-white rounded-2xl border border-slate-200 shadow-sm mb-6 overflow-hidden">
        <button
          type="button"
          class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left hover:bg-slate-50/70 transition"
          @click="showMessageEditor = !showMessageEditor"
        >
          <div class="min-w-0">
            <div class="flex items-center gap-2">
              <span class="text-sm font-extrabold text-slate-900 kh-text">
                សារអញ្ជើញភ្ញៀវ &bull; Invitation Message
              </span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">
                Auto-Personalized
              </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5 kh-text truncate max-w-2xl">
              {{ sampleMessagePreview }}
            </p>
          </div>
          <span class="shrink-0 text-xs font-bold text-blue-700">
            {{ showMessageEditor ? 'Hide ▲' : 'Change Style ▼' }}
          </span>
        </button>

        <div v-if="showMessageEditor" class="px-5 pb-5 pt-3 border-t border-slate-100 space-y-4">
          <!-- 1-Click Message Style Cards -->
          <div>
            <div class="text-xs font-bold text-slate-700 mb-2 kh-text">
              1. ជ្រើសរើសរចនាប័ទ្មសារ &bull; Choose a Message Style (Guest Name &amp; Link are added automatically):
            </div>
            <div class="grid sm:grid-cols-3 gap-2.5">
              <button
                v-for="preset in messagePresets"
                :key="preset.id"
                type="button"
                class="text-left p-3.5 rounded-xl border transition"
                :class="selectedPresetId === preset.id
                  ? 'border-blue-600 bg-blue-50/70 ring-2 ring-blue-100'
                  : 'border-slate-200 bg-white hover:border-slate-300'"
                @click="applyMessagePreset(preset.id)"
              >
                <div class="text-xs font-extrabold text-slate-900 kh-text">{{ preset.label }}</div>
                <div class="text-[11px] text-slate-500 mt-0.5 kh-text">{{ preset.desc }}</div>
              </button>
            </div>
          </div>

          <!-- Optional Extra Closing Note (Plain Text, Zero Code!) -->
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">
              2. បន្ថែមពាក្យអរគុណ (ស្រេចចិត្ត) &bull; Optional Closing Note
            </label>
            <input
              v-model="extraClosingNote"
              type="text"
              placeholder="e.g. សូមអរគុណទុកជាមុន! ឬ We look forward to seeing you!"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              @input="syncMessageFromSimpleControls"
            />
          </div>

          <!-- Live Human-Readable Preview -->
          <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-500 mb-1">
              Preview (What Your Guest Will Receive on Telegram / WhatsApp)
            </div>
            <p class="text-xs text-slate-800 kh-text whitespace-pre-wrap break-words">
              {{ sampleMessagePreview }}
            </p>
          </div>

          <div class="flex items-center justify-end gap-2.5">
            <button
              type="button"
              :disabled="savingMessageTemplate"
              class="px-5 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-60 shadow-sm"
              @click="saveMessageTemplate"
            >
              {{ savingMessageTemplate ? 'Saving...' : 'Save Message Style' }}
            </button>
          </div>
        </div>
      </div>

      <!-- Search & Filter Bar + Guest List -->
      <template v-if="activeSubTab === 'guests'">
      <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 space-y-3">
        <div class="grid md:grid-cols-12 gap-3 items-center">
          <!-- Search Input -->
          <div class="md:col-span-5">
            <input
              v-model="searchQuery"
              type="search"
              placeholder="Search guest by name or phone..."
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            />
          </div>

          <!-- Group Filter -->
          <div class="md:col-span-3">
            <select
              v-model="groupFilter"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            >
              <option v-for="grp in groupFilterOptions" :key="grp" :value="grp">
                Group: {{ grp }}
              </option>
            </select>
          </div>

          <!-- Status Filter -->
          <div class="md:col-span-3">
            <select
              v-model="statusFilter"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            >
              <option v-for="st in statusFilterOptions" :key="st" :value="st">
                Status: {{ st }}
              </option>
            </select>
          </div>

          <!-- Reset Filters -->
          <div class="md:col-span-1 flex justify-end">
            <button
              v-if="hasActiveFilters"
              type="button"
              class="w-full px-3 py-2.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-600 hover:bg-slate-100"
              @click="clearFilters"
            >
              Reset
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between text-xs text-slate-500">
          <span>
            Showing <strong class="text-slate-800">{{ filteredGuests.length }}</strong> of
            <strong class="text-slate-800">{{ guests.length }}</strong> guest(s)
          </span>
          <span class="hidden sm:inline">
            Tip: Clicking Copy, Telegram, or WhatsApp automatically marks the guest as <strong>Sent</strong>.
          </span>
        </div>
      </div>

      <!-- Guest List / Table -->
      <div v-if="guests.length === 0" class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">No Guests Added Yet</h2>
        <p class="text-sm text-slate-500 mb-5 kh-text">
          Add your first guest (invitationer) to generate their unique invitation link, QR code, and personalized Khmer/English greeting.
        </p>
        <button
          type="button"
          class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm"
          @click="openCreateGuestModal"
        >
          + Add First Guest
        </button>
      </div>

      <div v-else-if="filteredGuests.length === 0" class="bg-white rounded-2xl border border-slate-200 p-10 text-center">
        <p class="text-sm font-semibold text-slate-600 mb-3">No guests match your current search or filter.</p>
        <button
          type="button"
          class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100"
          @click="clearFilters"
        >
          Clear Filters
        </button>
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="guest in filteredGuests"
          :key="guest.id"
          class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-slate-300 transition shadow-sm"
        >
          <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <!-- Left: Guest Info & Statuses -->
            <div class="min-w-0 space-y-1.5">
              <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-base font-extrabold text-slate-900 kh-text">
                  <span v-if="guest.prefix" class="font-semibold text-slate-600 mr-1">{{ guest.prefix }}</span>
                  <span>{{ guest.fullName }}</span>
                </h3>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                  {{ guest.groupName || 'General' }}
                </span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">
                  Max {{ guest.maxPax }} pax
                </span>
              </div>

              <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                <span v-if="guest.phone" class="font-medium text-slate-700">
                  ☎ {{ guest.phone }}
                </span>
                <span v-if="guest.phone" class="text-slate-300">&bull;</span>

                <!-- Clickable Sent / Not Sent Toggle Badge -->
                <button
                  type="button"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold transition cursor-pointer"
                  :class="guest.sendStatus === 'sent'
                    ? 'bg-blue-100 text-blue-800 hover:bg-blue-200'
                    : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                  :title="guest.sendStatus === 'sent' ? 'Click to mark as Not Sent' : 'Click to mark as Sent'"
                  @click="toggleSendStatus(guest)"
                >
                  <span
                    class="w-1.5 h-1.5 rounded-full"
                    :class="guest.sendStatus === 'sent' ? 'bg-blue-600' : 'bg-slate-400'"
                  />
                  {{ guest.sendStatus === 'sent' ? 'Sent' : 'Not Sent' }}
                </button>

                <!-- Opened Status -->
                <span
                  v-if="guest.openedAt"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800"
                >
                  Opened ({{ guest.openCount || 1 }}x)
                </span>

                <!-- RSVP Status -->
                <span
                  v-if="guest.rsvp?.attendance === 'attending'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800"
                >
                  ✓ Attending ({{ guest.rsvp.guestsCount }} pax)
                </span>
                <span
                  v-else-if="guest.rsvp?.attendance === 'declined'"
                  class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700"
                >
                  ✕ Declined
                </span>
              </div>

              <!-- Optional RSVP Wish Message -->
              <p
                v-if="guest.rsvp?.wishMessage"
                class="text-xs text-slate-600 bg-slate-50 border border-slate-100 rounded-lg px-2.5 py-1.5 kh-text max-w-xl"
              >
                &ldquo;{{ guest.rsvp.wishMessage }}&rdquo;
              </p>
            </div>

            <!-- Right: Self-by-Self Sending Actions + CRUD -->
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
              <button
                type="button"
                class="px-3 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
                @click="copyGuestMessage(guest)"
              >
                Copy
              </button>
              <button
                type="button"
                class="px-3 py-2 rounded-xl text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 transition"
                @click="sendViaTelegram(guest)"
              >
                Telegram
              </button>
              <button
                type="button"
                class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition"
                @click="sendViaWhatsApp(guest)"
              >
                WhatsApp
              </button>
              <button
                type="button"
                class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition"
                @click="openQrModal(guest)"
              >
                QR Code
              </button>
              <a
                :href="`/i/${event.slug}?g=${guest.inviteToken}&preview=1`"
                target="_blank"
                rel="noopener"
                class="px-3 py-2 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-100 transition"
              >
                Preview
              </a>

              <span class="hidden sm:inline-block w-px h-5 bg-slate-200 mx-1" />

              <button
                type="button"
                class="px-2.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition"
                @click="openEditGuestModal(guest)"
              >
                Edit
              </button>
              <button
                type="button"
                class="px-2.5 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 transition"
                @click="confirmDeleteGuest(guest)"
              >
                Delete
              </button>
            </div>
          </div>
        </div>
      </div>
      </template>
    </template>

    <!-- Create / Edit Guest Modal -->
    <div
      v-if="showGuestModal"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
      @click.self="showGuestModal = false"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">
              {{ editingGuestId ? 'Edit Guest' : 'Add New Guest' }}
            </h2>
            <p class="text-xs text-slate-500">Personalize how this guest is addressed on their invitation card.</p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
            @click="showGuestModal = false"
          >
            ✕
          </button>
        </div>

        <form class="p-6 space-y-4" @submit.prevent="saveGuest">
          <!-- Prefix with Quick Khmer / EN Options -->
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Prefix / Title (Khmer / EN)</label>
            <input
              v-model="guestForm.prefix"
              placeholder="e.g. លោក / លោកស្រី"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            />
            <div class="flex flex-wrap gap-1.5 mt-2">
              <button
                v-for="opt in prefixPresets"
                :key="opt"
                type="button"
                class="px-2.5 py-1 rounded-lg text-xs font-semibold kh-text border transition"
                :class="guestForm.prefix === opt
                  ? 'bg-blue-50 border-blue-500 text-blue-700'
                  : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'"
                @click="guestForm.prefix = opt"
              >
                {{ opt }}
              </button>
            </div>
          </div>

          <!-- Full Name -->
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">
              Full Name <span class="text-red-500">*</span>
            </label>
            <input
              v-model="guestForm.fullName"
              required
              placeholder="e.g. ចាន់ វាសនា / Chan Veasna"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            />
          </div>

          <div class="grid grid-cols-2 gap-3.5">
            <!-- Group -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Group</label>
              <select
                v-model="guestForm.groupName"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              >
                <option value="VIP">VIP</option>
                <option value="Family">Family</option>
                <option value="Friends">Friends</option>
                <option value="Colleagues">Colleagues</option>
                <option value="General">General</option>
              </select>
            </div>

            <!-- Max Pax -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Max Guests (Pax)</label>
              <input
                v-model.number="guestForm.maxPax"
                type="number"
                min="1"
                max="20"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>
          </div>

          <!-- Phone -->
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number (Optional)</label>
            <input
              v-model="guestForm.phone"
              type="tel"
              placeholder="e.g. 012 345 678"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            />
          </div>

          <p v-if="guestFormError" class="text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2">
            {{ guestFormError }}
          </p>

          <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100">
            <button
              type="button"
              class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
              @click="showGuestModal = false"
            >
              Cancel
            </button>
            <button
              v-if="!editingGuestId"
              type="button"
              :disabled="savingGuest"
              class="px-4 py-2 rounded-xl text-sm font-bold border border-blue-200 bg-blue-50 text-blue-800 hover:bg-blue-100 disabled:opacity-60"
              @click="saveGuest(true)"
            >
              Save &amp; Add Another
            </button>
            <button
              type="submit"
              :disabled="savingGuest"
              class="px-5 py-2 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-60 shadow-sm"
            >
              {{ savingGuest ? 'Saving...' : (editingGuestId ? 'Save Changes' : 'Add Guest') }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Bulk Import CSV Modal -->
    <div
      v-if="showBulkModal"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="showBulkModal = false"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden my-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Bulk Import Guests (CSV)</h2>
            <p class="text-xs text-slate-500">
              Upload a UTF-8 <code>.csv</code> file or paste guest rows below. Format:
              <code>Prefix, Full Name, Group, Phone, MaxPax</code>
            </p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
            @click="showBulkModal = false"
          >
            ✕
          </button>
        </div>

        <div class="p-6 overflow-y-auto space-y-4">
          <!-- File Upload Drop / Picker -->
          <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3">
            <div class="text-xs text-slate-600">
              <span class="font-bold text-slate-800">Upload CSV file</span> (UTF-8 supported for Khmer script)
              <span v-if="bulkFileName" class="ml-2 text-emerald-700 font-bold">&bull; {{ bulkFileName }}</span>
            </div>
            <label class="px-3.5 py-2 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 cursor-pointer">
              Choose .csv File
              <input
                type="file"
                accept=".csv,text/csv,text/plain"
                class="hidden"
                @change="handleCsvFileUpload"
              />
            </label>
          </div>

          <!-- Paste Textarea -->
          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="text-xs font-bold text-slate-700">
                Or Paste Lines (<code>Prefix, Full Name, Group, Phone, MaxPax</code>)
              </label>
              <button
                type="button"
                class="text-[11px] font-bold text-blue-700 hover:underline"
                @click="insertSampleCsvRows"
              >
                Insert Sample Rows
              </button>
            </div>
            <textarea
              v-model="bulkRawText"
              rows="6"
              placeholder="លោក, សុខ ដារ៉ា, VIP, 012345678, 2&#10;កញ្ញា, ម៉ាលី សុជាតា, Friends, 0961234567, 1"
              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-mono kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
            />
          </div>

          <!-- Parsed Preview Summary -->
          <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-2.5">
            <div class="flex items-center justify-between">
              <span class="text-xs font-extrabold text-slate-800">
                Parsed Preview
              </span>
              <span
                class="px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                :class="parsedBulkRows.length > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
              >
                {{ parsedBulkRows.length }} valid guest row(s) detected
              </span>
            </div>

            <div v-if="parsedBulkRows.length > 0" class="overflow-x-auto">
              <table class="w-full text-left text-xs border-collapse">
                <thead>
                  <tr class="text-[11px] text-slate-500 border-b border-slate-200">
                    <th class="py-1 pr-2">Prefix</th>
                    <th class="py-1 pr-2">Full Name</th>
                    <th class="py-1 pr-2">Group</th>
                    <th class="py-1 pr-2">Phone</th>
                    <th class="py-1 text-right">MaxPax</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(row, idx) in parsedBulkRows.slice(0, 5)"
                    :key="idx"
                    class="border-b border-slate-100 last:border-0"
                  >
                    <td class="py-1.5 pr-2 kh-text text-slate-600">{{ row.prefix }}</td>
                    <td class="py-1.5 pr-2 kh-text font-bold text-slate-900">{{ row.fullName }}</td>
                    <td class="py-1.5 pr-2 text-slate-600">{{ row.groupName }}</td>
                    <td class="py-1.5 pr-2 text-slate-600 font-mono">{{ row.phone || '—' }}</td>
                    <td class="py-1.5 text-right font-bold text-slate-700">{{ row.maxPax }}</td>
                  </tr>
                </tbody>
              </table>
              <p v-if="parsedBulkRows.length > 5" class="text-[11px] text-slate-500 mt-1.5">
                ...and {{ parsedBulkRows.length - 5 }} more guest(s).
              </p>
            </div>
            <p v-else class="text-xs text-slate-500">
              Paste lines or choose a CSV file to preview parsed guest rows before importing.
            </p>
          </div>

          <p v-if="bulkError" class="text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2">
            {{ bulkError }}
          </p>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
            @click="showBulkModal = false"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="importingBulk || parsedBulkRows.length === 0"
            class="px-5 py-2 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50 shadow-sm transition"
            @click="submitBulkImport"
          >
            {{ importingBulk ? 'Importing...' : `Import ${parsedBulkRows.length} Guest(s)` }}
          </button>
        </div>
      </div>
    </div>

    <!-- QR Code Modal -->
    <div
      v-if="qrGuest"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
      @click.self="closeQrModal"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-sm overflow-hidden text-center">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
          <div class="text-left min-w-0">
            <h3 class="text-base font-extrabold text-slate-900">Guest Invitation QR</h3>
            <p class="text-xs text-slate-500 kh-text truncate">
              {{ qrGuest.prefix }} {{ qrGuest.fullName }}
            </p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
            @click="closeQrModal"
          >
            ✕
          </button>
        </div>

        <div class="p-6 space-y-4">
          <div class="inline-flex items-center justify-center p-3 rounded-2xl bg-white border border-slate-200 shadow-sm">
            <img
              v-if="qrDataUrl"
              :src="qrDataUrl"
              :alt="`QR Code for ${qrGuest.fullName}`"
              class="w-56 h-56 rounded-lg"
            />
            <div v-else class="w-56 h-56 flex items-center justify-center text-xs font-semibold text-slate-400">
              Generating QR...
            </div>
          </div>

          <div class="text-[11px] text-slate-500 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 break-all font-mono">
            {{ qrInviteUrl }}
          </div>

          <div class="flex items-center justify-center gap-2.5">
            <button
              type="button"
              class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-100"
              @click="copyGuestMessage(qrGuest)"
            >
              Copy Message
            </button>
            <a
              v-if="qrDataUrl"
              :href="qrDataUrl"
              :download="qrDownloadFilename"
              class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm"
            >
              Download PNG
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Printable Reception Event QR Poster Modal -->
    <div
      v-if="showEventPoster && event"
      class="fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="showEventPoster = false"
    >
      <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden my-auto">
        <div class="p-6 text-center bg-gradient-to-b from-amber-50 via-white to-amber-50/40 border-b border-amber-100">
          <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-amber-700 mb-1">
            SCAN TO OPEN DIGITAL INVITATION
          </div>
          <h2 class="text-xl font-extrabold text-slate-900 kh-text">{{ event.title }}</h2>
          <p class="text-sm font-bold text-amber-800 mt-0.5 kh-text">{{ event.hostLine }}</p>
          <p class="text-xs text-slate-500 mt-1 kh-text">{{ event.venueName }}</p>

          <div class="my-5 inline-block rounded-2xl bg-white p-4 border-2 border-amber-300 shadow-md">
            <img v-if="eventPosterQrUrl" :src="eventPosterQrUrl" alt="Public Event QR Code" class="w-52 h-52 mx-auto" />
          </div>

          <p class="text-[11px] font-mono text-slate-500 break-all px-2">{{ eventPosterPublicUrl }}</p>
        </div>
        <div class="p-4 flex flex-wrap items-center justify-center gap-2.5 bg-white">
          <a
            v-if="eventPosterQrUrl"
            :href="eventPosterQrUrl"
            :download="`event-qr-${event.slug}.png`"
            class="px-4 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800"
          >
            Download QR PNG
          </a>
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-300 text-slate-700 hover:bg-slate-100"
            @click="printEventPoster"
          >
            Print Standee
          </button>
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100"
            @click="showEventPoster = false"
          >
            Close
          </button>
        </div>
      </div>
    </div>

    <!-- Delete Guest Confirmation Modal -->
    <div
      v-if="deleteGuestTarget"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
      @click.self="deleteGuestTarget = null"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-extrabold text-slate-900 mb-2">Delete Guest?</h3>
        <p class="text-sm text-slate-600 mb-5 kh-text">
          Are you sure you want to remove
          <strong class="text-slate-900">{{ deleteGuestTarget.prefix }} {{ deleteGuestTarget.fullName }}</strong>
          from this event? Their personalized link will no longer work.
        </p>
        <div class="flex items-center justify-end gap-2.5">
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
            @click="deleteGuestTarget = null"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="deletingGuest"
            class="px-5 py-2 rounded-xl text-sm font-bold bg-red-600 text-white hover:bg-red-700 disabled:opacity-60"
            @click="executeDeleteGuest"
          >
            {{ deletingGuest ? 'Deleting...' : 'Delete Guest' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import QRCode from 'qrcode'
import type { Guest, InvitationEvent, InvitationTemplate } from '~/types/invitation'

const DEFAULT_MESSAGE_TEMPLATE =
  'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ សូមចុចមើលធៀបអញ្ជើញ៖ {invite_url}'

const route = useRoute()
const eventId = computed(() => String(route.params.id || ''))

const { user, loaded, fetchUser } = useAuth()
await fetchUser()

const event = ref<InvitationEvent | null>(null)
const template = ref<InvitationTemplate | null>(null)
const guests = ref<Guest[]>([])
const loadError = ref('')

const toast = ref('')
const toastType = ref<'success' | 'error'>('success')

// Greeting message style picker (no technical placeholders shown to user)
const showMessageEditor = ref(false)
const messageTemplateInput = ref(DEFAULT_MESSAGE_TEMPLATE)
const savingMessageTemplate = ref(false)
const selectedPresetId = ref<'formal-kh' | 'friendly-kh' | 'formal-en'>('formal-kh')
const extraClosingNote = ref('')

const messagePresets = [
  {
    id: 'formal-kh' as const,
    label: 'សុភាពផ្លូវការ (Formal Khmer)',
    desc: 'សម្រាប់ភ្ញៀវកិត្តិយស ចាស់ទុំ និងមិត្តរួមការងារ',
    base: 'សូមគោរពអញ្ជើញ {prefix} {name} ចូលរួមកម្មវិធី {event_title}។ សូមចុចមើលធៀបអញ្ជើញ៖ {invite_url}'
  },
  {
    id: 'friendly-kh' as const,
    label: 'ស្និទ្ធស្នាល (Friends)',
    desc: 'សម្រាប់មិត្តភក្តិ និងបងប្អូនជិតស្និទ្ធ',
    base: 'សួស្តី {prefix} {name}! សូមអញ្ជើញចូលរួមកម្មវិធី {event_title} ផងណា! ចុចមើលធៀបនៅទីនេះ៖ {invite_url}'
  },
  {
    id: 'formal-en' as const,
    label: 'English Formal',
    desc: 'For international guests & English-speaking friends',
    base: 'Dear {prefix} {name}, you are warmly invited to {event_title}. View your personal invitation: {invite_url}'
  }
]

function syncMessageFromSimpleControls() {
  const preset = messagePresets.find(p => p.id === selectedPresetId.value) || messagePresets[0]
  const note = extraClosingNote.value.trim()
  messageTemplateInput.value = note ? `${preset.base}\n${note}` : preset.base
}

function applyMessagePreset(id: 'formal-kh' | 'friendly-kh' | 'formal-en') {
  selectedPresetId.value = id
  syncMessageFromSimpleControls()
}

// Search & Filters
const searchQuery = ref('')
const groupFilter = ref('All')
const statusFilter = ref('All')
const groupFilterOptions = ['All', 'VIP', 'Family', 'Friends', 'Colleagues', 'General']
const statusFilterOptions = ['All', 'Not Sent', 'Sent', 'Opened', 'Attending', 'Declined']

// Create / Edit Guest Modal
const showGuestModal = ref(false)
const editingGuestId = ref<string | null>(null)
const savingGuest = ref(false)
const guestFormError = ref('')
const prefixPresets = ['លោក', 'លោកស្រី', 'កញ្ញា', 'លោក / លោកស្រី', 'Mr.', 'Ms.']
const guestForm = reactive({
  prefix: 'លោក / លោកស្រី',
  fullName: '',
  groupName: 'General',
  phone: '',
  maxPax: 2
})

// Delete Guest Modal
const deleteGuestTarget = ref<Guest | null>(null)
const deletingGuest = ref(false)

// QR Code Modal
const qrGuest = ref<Guest | null>(null)
const qrDataUrl = ref('')
const qrInviteUrl = ref('')
const showEventPoster = ref(false)
const eventPosterQrUrl = ref('')
const eventPosterPublicUrl = ref('')
const activeSubTab = ref<'guests' | 'wishes'>('guests')

const guestWishes = computed(() => guests.value.filter(g => Boolean(g.rsvp)))

async function copyPublicEventLink() {
  if (!event.value) return
  const url = `${getOrigin()}/i/${event.value.slug}`
  try {
    await navigator.clipboard.writeText(url)
    showToast('Public event link copied! Ready to share.')
  } catch {
    showToast(url)
  }
}

async function openEventPosterModal() {
  if (!event.value) return
  eventPosterPublicUrl.value = `${getOrigin()}/i/${event.value.slug}`
  showEventPoster.value = true
  try {
    eventPosterQrUrl.value = await QRCode.toDataURL(eventPosterPublicUrl.value, {
      width: 420,
      margin: 2,
      color: { dark: '#1e1b4b', light: '#ffffff' }
    })
  } catch {
    eventPosterQrUrl.value = ''
  }
}

function printEventPoster() {
  if (import.meta.client) window.print()
}

useHead(() => ({
  title: event.value ? `Guests — ${event.value.title}` : 'Manage Guests — DG Invitation'
}))

const kpis = computed(() => {
  const list = guests.value
  const attendingGuests = list.filter(g => g.rsvp?.attendance === 'attending')
  return {
    total: list.length,
    notSent: list.filter(g => g.sendStatus !== 'sent').length,
    sent: list.filter(g => g.sendStatus === 'sent').length,
    opened: list.filter(g => !!g.openedAt).length,
    attending: attendingGuests.length,
    attendingPax: attendingGuests.reduce((sum, g) => sum + (g.rsvp?.guestsCount || 1), 0)
  }
})

const hasActiveFilters = computed(() => {
  return searchQuery.value.trim() !== '' || groupFilter.value !== 'All' || statusFilter.value !== 'All'
})

const filteredGuests = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  return guests.value.filter((g) => {
    if (q) {
      const hay = `${g.prefix} ${g.fullName} ${g.phone}`.toLowerCase()
      if (!hay.includes(q)) return false
    }
    if (groupFilter.value !== 'All' && (g.groupName || 'General') !== groupFilter.value) {
      return false
    }
    if (statusFilter.value === 'Not Sent' && g.sendStatus !== 'not_sent') return false
    if (statusFilter.value === 'Sent' && g.sendStatus !== 'sent') return false
    if (statusFilter.value === 'Opened' && !g.openedAt) return false
    if (statusFilter.value === 'Attending' && g.rsvp?.attendance !== 'attending') return false
    if (statusFilter.value === 'Declined' && g.rsvp?.attendance !== 'declined') return false
    return true
  })
})

const sampleMessagePreview = computed(() => {
  const sampleGuest = guests.value[0] || {
    prefix: 'លោក / លោកស្រី',
    fullName: 'ចាន់ វាសនា',
    inviteToken: 'sample123'
  }
  const url = `${getOrigin()}/i/${event.value?.slug || 'event'}?g=${sampleGuest.inviteToken}`
  return formatMessage(messageTemplateInput.value, sampleGuest.prefix, sampleGuest.fullName, url)
})

const qrDownloadFilename = computed(() => {
  if (!qrGuest.value) return 'invitation-qr.png'
  const safeName = qrGuest.value.fullName.replace(/[^a-zA-Z0-9\u1780-\u17FF]+/g, '-').replace(/^-|-$/g, '')
  return `qr-${safeName || qrGuest.value.inviteToken}.png`
})

function showToast(message: string, type: 'success' | 'error' = 'success') {
  toast.value = message
  toastType.value = type
  if (import.meta.client) {
    setTimeout(() => {
      if (toast.value === message) toast.value = ''
    }, 4000)
  }
}

const requestUrl = useRequestURL()
function getOrigin() {
  return requestUrl.origin || ''
}

function buildInviteUrl(guest: Guest) {
  return `${getOrigin()}/i/${event.value?.slug || ''}?g=${guest.inviteToken}`
}

function formatMessage(tpl: string, prefix: string, fullName: string, inviteUrl: string) {
  const base = (tpl || DEFAULT_MESSAGE_TEMPLATE)
    .replaceAll('{prefix}', prefix || '')
    .replaceAll('{name}', fullName || '')
    .replaceAll('{event_title}', event.value?.title || '')
    .replaceAll('{invite_url}', inviteUrl)
    .replace(/\s{2,}/g, ' ')
    .trim()

  if (!base.includes(inviteUrl)) {
    return `${base}\n${inviteUrl}`
  }
  return base
}

function buildPersonalizedMessage(guest: Guest) {
  const inviteUrl = buildInviteUrl(guest)
  return formatMessage(event.value?.messageTemplate || messageTemplateInput.value, guest.prefix, guest.fullName, inviteUrl)
}

function clearFilters() {
  searchQuery.value = ''
  groupFilter.value = 'All'
  statusFilter.value = 'All'
}

async function loadEventData() {
  if (!user.value || !eventId.value) return
  loadError.value = ''
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{
      event: InvitationEvent
      template: InvitationTemplate | null
      guests: Guest[]
    }>(`/api/events/${eventId.value}`, { headers })
    event.value = res.event
    template.value = res.template
    guests.value = res.guests || []
    messageTemplateInput.value = res.event.messageTemplate || DEFAULT_MESSAGE_TEMPLATE
  } catch (err: any) {
    loadError.value = err?.data?.statusMessage || 'Event not found or access denied.'
  }
}

function insertPlaceholder(tag: string) {
  messageTemplateInput.value = `${messageTemplateInput.value}${messageTemplateInput.value.endsWith(' ') ? '' : ' '}${tag}`
}

function resetDefaultMessageTemplate() {
  messageTemplateInput.value = DEFAULT_MESSAGE_TEMPLATE
}

async function saveMessageTemplate() {
  if (!event.value) return
  savingMessageTemplate.value = true
  try {
    const res = await $fetch<{ event: InvitationEvent }>(`/api/events/${event.value.id}`, {
      method: 'PUT',
      body: { messageTemplate: messageTemplateInput.value }
    })
    event.value = res.event
    showToast('Greeting message template saved!')
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Failed to save message template.', 'error')
  } finally {
    savingMessageTemplate.value = false
  }
}

function openCreateGuestModal() {
  editingGuestId.value = null
  guestFormError.value = ''
  guestForm.prefix = 'លោក / លោកស្រី'
  guestForm.fullName = ''
  guestForm.groupName = 'General'
  guestForm.phone = ''
  guestForm.maxPax = 2
  showGuestModal.value = true
}

function openEditGuestModal(guest: Guest) {
  editingGuestId.value = guest.id
  guestFormError.value = ''
  guestForm.prefix = guest.prefix
  guestForm.fullName = guest.fullName
  guestForm.groupName = guest.groupName || 'General'
  guestForm.phone = guest.phone || ''
  guestForm.maxPax = guest.maxPax || 1
  showGuestModal.value = true
}

async function saveGuest(keepOpen = false) {
  if (!event.value) return
  if (!guestForm.fullName.trim()) {
    guestFormError.value = 'Guest full name is required.'
    return
  }

  savingGuest.value = true
  guestFormError.value = ''
  try {
    if (editingGuestId.value) {
      const res = await $fetch<{ guest: Guest }>(
        `/api/events/${event.value.id}/guests/${editingGuestId.value}`,
        {
          method: 'PUT',
          body: {
            prefix: guestForm.prefix.trim(),
            fullName: guestForm.fullName.trim(),
            groupName: guestForm.groupName,
            phone: guestForm.phone.trim(),
            maxPax: Math.max(1, Number(guestForm.maxPax) || 1)
          }
        }
      )
      const idx = guests.value.findIndex(g => g.id === res.guest.id)
      if (idx !== -1) guests.value[idx] = res.guest
      showToast(`Updated guest "${res.guest.fullName}".`)
    } else {
      const res = await $fetch<{ guest: Guest }>(`/api/events/${event.value.id}/guests`, {
        method: 'POST',
        body: {
          prefix: guestForm.prefix.trim(),
          fullName: guestForm.fullName.trim(),
          groupName: guestForm.groupName,
          phone: guestForm.phone.trim(),
          maxPax: Math.max(1, Number(guestForm.maxPax) || 1)
        }
      })
      guests.value.unshift(res.guest)
      showToast(`Added guest "${res.guest.fullName}".`)
      if (keepOpen) {
        guestForm.fullName = ''
        guestForm.phone = ''
        return
      }
    }
    showGuestModal.value = false
  } catch (err: any) {
    guestFormError.value = err?.data?.statusMessage || 'Failed to save guest.'
  } finally {
    savingGuest.value = false
  }
}

function confirmDeleteGuest(guest: Guest) {
  deleteGuestTarget.value = guest
}

async function executeDeleteGuest() {
  if (!event.value || !deleteGuestTarget.value) return
  deletingGuest.value = true
  try {
    const gid = deleteGuestTarget.value.id
    const name = deleteGuestTarget.value.fullName
    await $fetch(`/api/events/${event.value.id}/guests/${gid}`, { method: 'DELETE' })
    guests.value = guests.value.filter(g => g.id !== gid)
    deleteGuestTarget.value = null
    showToast(`Deleted guest "${name}".`)
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Failed to delete guest.', 'error')
  } finally {
    deletingGuest.value = false
  }
}

async function updateSendStatus(guest: Guest, nextStatus: 'sent' | 'not_sent') {
  if (!event.value) return
  try {
    const res = await $fetch<{ guest: Guest }>(
      `/api/events/${event.value.id}/guests/${guest.id}`,
      {
        method: 'PUT',
        body: { sendStatus: nextStatus }
      }
    )
    const idx = guests.value.findIndex(g => g.id === guest.id)
    if (idx !== -1) guests.value[idx] = res.guest
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Could not update send status.', 'error')
  }
}

async function toggleSendStatus(guest: Guest) {
  const next = guest.sendStatus === 'sent' ? 'not_sent' : 'sent'
  await updateSendStatus(guest, next)
  showToast(`Marked ${guest.fullName} as ${next === 'sent' ? 'Sent' : 'Not Sent'}.`)
}

async function markSentIfNeeded(guest: Guest) {
  if (guest.sendStatus !== 'sent') {
    await updateSendStatus(guest, 'sent')
  }
}

async function copyGuestMessage(guest: Guest) {
  const text = buildPersonalizedMessage(guest)
  try {
    if (import.meta.client && navigator.clipboard) {
      await navigator.clipboard.writeText(text)
    }
    await markSentIfNeeded(guest)
    showToast(`Copied personalized invitation for ${guest.fullName} & marked as Sent!`)
  } catch {
    showToast('Could not access clipboard. Please copy manually from QR modal.', 'error')
  }
}

async function sendViaTelegram(guest: Guest) {
  const url = buildInviteUrl(guest)
  const rawTemplate = event.value?.messageTemplate || messageTemplateInput.value || DEFAULT_MESSAGE_TEMPLATE
  const textWithoutUrl = rawTemplate
    .replaceAll('{prefix}', guest.prefix || '')
    .replaceAll('{name}', guest.fullName || '')
    .replaceAll('{event_title}', event.value?.title || '')
    .replaceAll('{invite_url}', '')
    .replace(/\s{2,}/g, ' ')
    .trim()

  const shareUrl = `https://t.me/share/url?url=${encodeURIComponent(url)}&text=${encodeURIComponent(textWithoutUrl)}`
  if (import.meta.client) {
    window.open(shareUrl, '_blank', 'noopener,noreferrer')
  }
  await markSentIfNeeded(guest)
  showToast(`Opened Telegram share for ${guest.fullName} & marked as Sent.`)
}

async function sendViaWhatsApp(guest: Guest) {
  const text = buildPersonalizedMessage(guest)
  const shareUrl = `https://wa.me/?text=${encodeURIComponent(text)}`
  if (import.meta.client) {
    window.open(shareUrl, '_blank', 'noopener,noreferrer')
  }
  await markSentIfNeeded(guest)
  showToast(`Opened WhatsApp share for ${guest.fullName} & marked as Sent.`)
}

async function openQrModal(guest: Guest) {
  qrGuest.value = guest
  qrDataUrl.value = ''
  const url = buildInviteUrl(guest)
  qrInviteUrl.value = url
  try {
    qrDataUrl.value = await QRCode.toDataURL(url, {
      width: 320,
      margin: 2,
      color: {
        dark: '#0f172a',
        light: '#ffffff'
      }
    })
  } catch {
    showToast('Failed to generate QR code.', 'error')
  }
}

function closeQrModal() {
  qrGuest.value = null
  qrDataUrl.value = ''
  qrInviteUrl.value = ''
}

// Bulk Import CSV state & helpers
const showBulkModal = ref(false)
const bulkRawText = ref('')
const bulkFileName = ref('')
const importingBulk = ref(false)
const bulkError = ref('')

interface ParsedCsvGuest {
  prefix: string
  fullName: string
  groupName: string
  phone: string
  maxPax: number
}

function splitCsvLine(line: string): string[] {
  const result: string[] = []
  let current = ''
  let inQuotes = false
  for (let i = 0; i < line.length; i++) {
    const ch = line[i]
    if (ch === '"') {
      if (inQuotes && line[i + 1] === '"') {
        current += '"'
        i++
      } else {
        inQuotes = !inQuotes
      }
    } else if (ch === ',' && !inQuotes) {
      result.push(current.trim())
      current = ''
    } else {
      current += ch
    }
  }
  result.push(current.trim())
  return result
}

const parsedBulkRows = computed<ParsedCsvGuest[]>(() => {
  const raw = bulkRawText.value.replace(/^\uFEFF/, '')
  const lines = raw.split(/\r?\n/).map(l => l.trim()).filter(Boolean)
  const rows: ParsedCsvGuest[] = []

  for (let i = 0; i < lines.length; i++) {
    const cols = splitCsvLine(lines[i])
    if (cols.length === 0) continue

    // Skip header row if detected on first line
    if (
      i === 0 &&
      cols[0].toLowerCase().includes('prefix') &&
      (cols[1] || '').toLowerCase().includes('name')
    ) {
      continue
    }

    // Support both "Prefix, Full Name, Group, Phone, MaxPax" and single-column "Full Name"
    let prefix = 'លោក / លោកស្រី'
    let fullName = ''
    let groupName = 'General'
    let phone = ''
    let maxPax = 2

    if (cols.length === 1) {
      fullName = cols[0]
    } else {
      prefix = cols[0] || 'លោក / លោកស្រី'
      fullName = cols[1] || ''
      groupName = cols[2] || 'General'
      phone = cols[3] || ''
      const parsedPax = Number.parseInt(cols[4] || '', 10)
      maxPax = Number.isFinite(parsedPax) && parsedPax > 0 ? Math.min(parsedPax, 50) : 2
    }

    if (fullName.trim()) {
      rows.push({
        prefix: prefix.trim(),
        fullName: fullName.trim(),
        groupName: groupName.trim() || 'General',
        phone: phone.trim(),
        maxPax
      })
    }
  }
  return rows
})

function openBulkImportModal() {
  bulkRawText.value = ''
  bulkFileName.value = ''
  bulkError.value = ''
  showBulkModal.value = true
}

function insertSampleCsvRows() {
  bulkRawText.value = [
    'លោក, សុខ ដារ៉ា, VIP, 012345678, 2',
    'កញ្ញា, ម៉ាលី សុជាតា, Friends, 0961234567, 1',
    'លោក / លោកស្រី, ចាន់ វាសនា, Family, 017888999, 4'
  ].join('\n')
}

function handleCsvFileUpload(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input?.files?.[0]
  if (!file) return
  bulkFileName.value = file.name
  const reader = new FileReader()
  reader.onload = () => {
    bulkRawText.value = String(reader.result || '')
  }
  reader.onerror = () => {
    bulkError.value = 'Could not read selected file.'
  }
  reader.readAsText(file, 'UTF-8')
}

async function submitBulkImport() {
  if (!event.value || parsedBulkRows.value.length === 0) return
  importingBulk.value = true
  bulkError.value = ''
  try {
    const res = await $fetch<{ importedCount: number; guests: Guest[] }>(
      `/api/events/${event.value.id}/guests/bulk`,
      {
        method: 'POST',
        body: { guests: parsedBulkRows.value }
      }
    )
    guests.value = [...(res.guests || []), ...guests.value]
    showBulkModal.value = false
    showToast(`Imported ${res.importedCount} guest(s) successfully!`)
  } catch (err: any) {
    bulkError.value = err?.data?.statusMessage || 'Bulk import failed.'
  } finally {
    importingBulk.value = false
  }
}

function csvEscape(val: unknown): string {
  const str = String(val ?? '')
  if (/[",\r\n]/.test(str)) {
    return `"${str.replaceAll('"', '""')}"`
  }
  return str
}

function exportGuestsCsv() {
  if (!event.value || guests.value.length === 0) return
  const headers = [
    'Prefix',
    'Full Name',
    'Group',
    'Phone',
    'Max Pax',
    'Send Status',
    'Opened',
    'Attendance',
    'Attending Pax',
    'Wish Message',
    'Invite Link'
  ]

  const lines = [headers.map(csvEscape).join(',')]
  for (const g of guests.value) {
    const row = [
      g.prefix || '',
      g.fullName || '',
      g.groupName || 'General',
      g.phone || '',
      g.maxPax || 1,
      g.sendStatus === 'sent' ? 'Sent' : 'Not Sent',
      g.openedAt ? `Yes (${g.openCount || 1}x)` : 'No',
      g.rsvp ? (g.rsvp.attendance === 'attending' ? 'Attending' : 'Declined') : 'Pending',
      g.rsvp?.attendance === 'attending' ? g.rsvp.guestsCount : 0,
      g.rsvp?.wishMessage || '',
      buildInviteUrl(g)
    ]
    lines.push(row.map(csvEscape).join(','))
  }

  const csvContent = '\uFEFF' + lines.join('\r\n')
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.href = url
  link.download = `guests-${event.value.slug || event.value.id}.csv`
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
  URL.revokeObjectURL(url)
  showToast(`Exported ${guests.value.length} guest(s) to UTF-8 CSV!`)
}

await loadEventData()
</script>
