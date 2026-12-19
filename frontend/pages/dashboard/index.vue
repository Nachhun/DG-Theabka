<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Loading Auth State -->
    <div v-if="!loaded" class="py-20 text-center text-sm font-semibold text-slate-500">
      Loading your workspace...
    </div>

    <!-- Guest / Unauthenticated Prompt -->
    <div
      v-else-if="!user"
      class="max-w-xl mx-auto bg-white border border-slate-200 rounded-2xl p-8 text-center shadow-sm"
    >
      <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-blue-700 to-amber-500 text-white font-extrabold text-xl flex items-center justify-center shadow-sm">
        DG
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900 mb-2">
        Sign In to Manage Your Events
      </h1>
      <p class="text-sm text-slate-600 mb-6 kh-text">
        សូមចូលគណនី ឬបង្កើតគណនីថ្មី ដើម្បីបង្កើតធៀបអញ្ជើញឌីជីថល គ្រប់គ្រងបញ្ជីភ្ញៀវ និងផ្ញើធៀបផ្ទាល់ខ្លួនតាម Telegram / WhatsApp។
      </p>
      <div class="flex flex-wrap items-center justify-center gap-3">
        <NuxtLink
          to="/login"
          class="px-6 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
        >
          Sign In
        </NuxtLink>
        <NuxtLink
          to="/register"
          class="px-6 py-2.5 rounded-xl text-sm font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 transition"
        >
          Join Free
        </NuxtLink>
      </div>
    </div>

    <!-- Authenticated Host Dashboard -->
    <template v-else>
      <!-- Header -->
      <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-blue-700">
            Host Dashboard
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
            My Events &amp; Invitations
          </h1>
          <p class="text-sm text-slate-500 mt-0.5 kh-text">
            គ្រប់គ្រងកម្មវិធី ជ្រើសរើសម៉ូតធៀបអញ្ជើញ និងតាមដានការឆ្លើយតបរបស់ភ្ញៀវ
          </p>
        </div>
        <button
          type="button"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
          @click="openCreateModal"
        >
          <span class="text-base leading-none">+</span>
          <span>Create New Event</span>
        </button>
      </div>

      <!-- Toast Notification -->
      <div
        v-if="toast"
        class="mb-5 px-4 py-3 rounded-xl border text-sm font-semibold flex items-center justify-between gap-3"
        :class="toastType === 'error'
          ? 'bg-red-50 border-red-200 text-red-800'
          : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
      >
        <span>{{ toast }}</span>
        <button type="button" class="text-xs font-bold opacity-70 hover:opacity-100" @click="toast = ''">
          Dismiss
        </button>
      </div>

      <!-- Summary KPI Strip -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Events</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ events.length }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Guests</div>
          <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ aggregateStats.total }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Invites Sent</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ aggregateStats.sent }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Attending RSVP</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ aggregateStats.attending }}</div>
        </div>
      </div>

      <!-- Loading Events -->
      <div v-if="loadingEvents" class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-sm font-semibold text-slate-500">
        Loading events...
      </div>

      <!-- Empty State -->
      <div
        v-else-if="events.length === 0"
        class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center"
      >
        <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl font-bold">
          ✉
        </div>
        <h2 class="text-lg font-extrabold text-slate-900 mb-1">No Events Yet</h2>
        <p class="text-sm text-slate-500 max-w-md mx-auto mb-5 kh-text">
          Create your first digital invitation event, pick a Khmer or modern template, and start sending personalized links to your guests.
        </p>
        <button
          type="button"
          class="px-5 py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
          @click="openCreateModal"
        >
          + Create New Event
        </button>
      </div>

      <!-- Event Cards Grid -->
      <div v-else class="grid md:grid-cols-2 gap-5">
        <article
          v-for="ev in events"
          :key="ev.id"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:border-slate-300 transition flex flex-col overflow-hidden"
        >
          <!-- Top Accent Strip matching template primary color -->
          <div
            class="h-1.5 w-full"
            :style="{ backgroundColor: getTemplateColor(ev.templateId, 'primary') }"
          />

          <div class="p-5 flex-1 flex flex-col">
            <!-- Event Header & Template Badge -->
            <div class="flex items-start justify-between gap-3 mb-3">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                  <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">
                    {{ ev.eventType || 'Event' }}
                  </span>
                  <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200/70"
                  >
                    <span
                      class="w-2.5 h-2.5 rounded-full border border-black/10"
                      :style="{ backgroundColor: getTemplateColor(ev.templateId, 'primary') }"
                    />
                    {{ ev.templateName }}
                  </span>
                  <span
                    v-if="ev.khqrGift?.enabled"
                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70 kh-text"
                  >
                    KHQR ចងដៃ
                  </span>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900 kh-text truncate" :title="ev.title">
                  {{ ev.title }}
                </h2>
                <p class="text-sm font-semibold text-slate-600 kh-text">
                  {{ ev.hostLine }}
                </p>
              </div>
              <span
                class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase"
                :class="ev.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'"
              >
                {{ ev.status }}
              </span>
            </div>

            <!-- Date & Venue -->
            <div class="text-xs text-slate-500 space-y-1 mb-4">
              <div class="flex items-center gap-2">
                <span class="font-bold text-slate-700">Date:</span>
                <span>{{ formatDate(ev.eventDate) }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="font-bold text-slate-700">Venue:</span>
                <span class="kh-text truncate">{{ ev.venueName || 'TBD' }}</span>
              </div>
            </div>

            <!-- KPIs Row -->
            <div class="grid grid-cols-4 gap-2 mb-5">
              <div class="rounded-xl bg-slate-50 border border-slate-100 px-3 py-2.5 text-center">
                <div class="text-[11px] font-bold text-slate-500">Total</div>
                <div class="text-lg font-extrabold text-slate-900">{{ ev.stats.total }}</div>
              </div>
              <div class="rounded-xl bg-blue-50/70 border border-blue-100 px-3 py-2.5 text-center">
                <div class="text-[11px] font-bold text-blue-700">Sent</div>
                <div class="text-lg font-extrabold text-blue-800">{{ ev.stats.sent }}</div>
              </div>
              <div class="rounded-xl bg-amber-50/70 border border-amber-100 px-3 py-2.5 text-center">
                <div class="text-[11px] font-bold text-amber-700">Opened</div>
                <div class="text-lg font-extrabold text-amber-800">{{ ev.stats.opened }}</div>
              </div>
              <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 px-3 py-2.5 text-center">
                <div class="text-[11px] font-bold text-emerald-700">Attending</div>
                <div class="text-lg font-extrabold text-emerald-800">{{ ev.stats.attending }}</div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-auto pt-3 border-t border-slate-100 flex flex-wrap items-center gap-2">
              <NuxtLink
                :to="`/dashboard/events/${ev.id}/guests`"
                class="flex-1 min-w-[170px] text-center px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm transition"
              >
                Manage Guests &amp; Send
              </NuxtLink>
              <a
                :href="`/i/${ev.slug}?preview=1`"
                target="_blank"
                rel="noopener"
                class="px-3.5 py-2.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-100 transition"
              >
                Open Public Card
              </a>
              <button
                type="button"
                class="px-3.5 py-2.5 rounded-xl text-xs font-bold border border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 transition"
                @click="openEditEventModal(ev)"
              >
                Edit Event
              </button>
              <button
                type="button"
                class="px-3.5 py-2.5 rounded-xl text-xs font-bold border border-amber-200 bg-amber-50 text-amber-800 hover:bg-amber-100 transition"
                @click="openChangeTemplateModal(ev)"
              >
                Change Template
              </button>
              <button
                type="button"
                class="px-3.5 py-2.5 rounded-xl text-xs font-bold border border-red-200 text-red-600 hover:bg-red-50 transition"
                @click="confirmDeleteEvent(ev)"
              >
                Delete Event
              </button>
            </div>
          </div>
        </article>
      </div>
    </template>

    <!-- Create New Event Modal -->
    <div
      v-if="showCreateModal"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="showCreateModal = false"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden my-auto">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Create New Event</h2>
            <p class="text-xs text-slate-500">Fill in event details and choose an invitation UI template.</p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
            @click="showCreateModal = false"
          >
            ✕
          </button>
        </div>

        <form class="p-6 overflow-y-auto space-y-5" @submit.prevent="createEvent">
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">
                Event Title <span class="text-red-500">*</span>
              </label>
              <input
                v-model="createForm.title"
                required
                placeholder="e.g. ពិធីមង្គលការ សុខា និង ដារ៉ា / Sokha & Dara Wedding"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Event Type</label>
              <select
                v-model="createForm.eventType"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              >
                <option value="Wedding">Wedding (ពិធីមង្គលការ)</option>
                <option value="Engagement">Engagement (ពិធីភ្ជាប់ពាក្យ)</option>
                <option value="Birthday">Birthday (ពិធីខួបកំណើត)</option>
                <option value="Housewarming">Housewarming (ពិធីឡើងផ្ទះថ្មី)</option>
                <option value="Corporate">Corporate / Gala</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Host Line</label>
              <input
                v-model="createForm.hostLine"
                placeholder="e.g. Sokha & Dara"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Event Date &amp; Time</label>
              <input
                v-model="createForm.eventDate"
                type="datetime-local"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Venue Name</label>
              <input
                v-model="createForm.venueName"
                placeholder="e.g. Sofitel Phnom Penh Phokeethra"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Venue Address</label>
              <input
                v-model="createForm.venueAddress"
                placeholder="e.g. 26 Old August Site, Sothearos Blvd, Phnom Penh"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps URL</label>
              <input
                v-model="createForm.mapUrl"
                type="url"
                placeholder="https://maps.google.com/?q=..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">Greeting Text (Khmer / EN)</label>
              <textarea
                v-model="createForm.greetingText"
                rows="3"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>
          </div>

          <!-- Visual Template Picker -->
          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="block text-xs font-bold text-slate-700">
                Visual Template Picker <span class="text-red-500">*</span>
              </label>
              <span class="text-[11px] font-semibold text-slate-500">
                {{ templates.length }} active template(s)
              </span>
            </div>

            <div v-if="templates.length === 0" class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
              No active templates found. Please ask an admin to publish a template.
            </div>

            <div v-else class="grid sm:grid-cols-3 gap-3">
              <button
                v-for="tpl in templates"
                :key="tpl.id"
                type="button"
                class="text-left rounded-2xl border p-3 transition relative overflow-hidden"
                :class="createForm.templateId === tpl.id
                  ? 'border-blue-600 ring-2 ring-blue-100 bg-blue-50/30'
                  : 'border-slate-200 hover:border-slate-300 bg-white'"
                @click="createForm.templateId = tpl.id"
              >
                <!-- Mini Visual Card Preview -->
                <div
                  class="rounded-xl p-3 mb-2.5 border border-black/5 text-center"
                  :style="{
                    backgroundColor: tpl.uiConfig.colors.background,
                    color: tpl.uiConfig.colors.text
                  }"
                >
                  <div
                    class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold mb-1.5 kh-text"
                    :style="{
                      backgroundColor: tpl.uiConfig.colors.surface,
                      color: tpl.uiConfig.colors.primary,
                      border: `1px solid ${tpl.uiConfig.colors.accent}`
                    }"
                  >
                    {{ tpl.uiConfig.coverBadgeText || tpl.category }}
                  </div>
                  <div
                    class="text-xs font-extrabold truncate kh-serif"
                    :style="{ color: tpl.uiConfig.colors.primary }"
                  >
                    {{ createForm.hostLine || 'Sokha & Dara' }}
                  </div>
                  <div class="mt-2 flex items-center justify-center gap-1">
                    <span class="w-3 h-3 rounded-full border border-black/15" :style="{ backgroundColor: tpl.uiConfig.colors.primary }" />
                    <span class="w-3 h-3 rounded-full border border-black/15" :style="{ backgroundColor: tpl.uiConfig.colors.accent }" />
                    <span class="w-3 h-3 rounded-full border border-black/15" :style="{ backgroundColor: tpl.uiConfig.colors.surface }" />
                  </div>
                </div>

                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">{{ tpl.name }}</div>
                    <div class="text-[11px] text-slate-500 truncate">{{ tpl.category }}</div>
                  </div>
                  <span
                    v-if="createForm.templateId === tpl.id"
                    class="shrink-0 w-5 h-5 rounded-full bg-blue-700 text-white text-[11px] font-bold flex items-center justify-center"
                  >
                    ✓
                  </span>
                </div>
              </button>
            </div>
          </div>

          <p v-if="formError" class="text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2.5">
            {{ formError }}
          </p>

          <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
              @click="showCreateModal = false"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-60 shadow-sm transition"
            >
              {{ submitting ? 'Creating...' : 'Create Event' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Change Template Modal -->
    <div
      v-if="templateModalEvent"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
      @click.self="templateModalEvent = null"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[85vh] flex flex-col overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Change Invitation Template</h2>
            <p class="text-xs text-slate-500 kh-text">{{ templateModalEvent.title }}</p>
          </div>
          <button
            type="button"
            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
            @click="templateModalEvent = null"
          >
            ✕
          </button>
        </div>

        <div class="p-6 overflow-y-auto">
          <div class="grid sm:grid-cols-3 gap-3">
            <button
              v-for="tpl in templates"
              :key="tpl.id"
              type="button"
              class="text-left rounded-2xl border p-3 transition"
              :class="selectedTemplateId === tpl.id
                ? 'border-blue-600 ring-2 ring-blue-100 bg-blue-50/30'
                : 'border-slate-200 hover:border-slate-300 bg-white'"
              @click="selectedTemplateId = tpl.id"
            >
              <div
                class="rounded-xl p-3 mb-2.5 border border-black/5 text-center"
                :style="{
                  backgroundColor: tpl.uiConfig.colors.background,
                  color: tpl.uiConfig.colors.text
                }"
              >
                <div
                  class="inline-block px-2 py-0.5 rounded-full text-[9px] font-bold mb-1 kh-text"
                  :style="{
                    backgroundColor: tpl.uiConfig.colors.surface,
                    color: tpl.uiConfig.colors.primary,
                    border: `1px solid ${tpl.uiConfig.colors.accent}`
                  }"
                >
                  {{ tpl.uiConfig.coverBadgeText || tpl.category }}
                </div>
                <div class="text-xs font-extrabold truncate kh-serif" :style="{ color: tpl.uiConfig.colors.primary }">
                  {{ templateModalEvent.hostLine }}
                </div>
              </div>
              <div class="flex items-center justify-between gap-2">
                <div class="min-w-0">
                  <div class="text-xs font-extrabold text-slate-900 truncate">{{ tpl.name }}</div>
                  <div class="text-[11px] text-slate-500 truncate">{{ tpl.category }}</div>
                </div>
                <span
                  v-if="selectedTemplateId === tpl.id"
                  class="shrink-0 w-5 h-5 rounded-full bg-blue-700 text-white text-[11px] font-bold flex items-center justify-center"
                >
                  ✓
                </span>
              </div>
            </button>
          </div>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
            @click="templateModalEvent = null"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="savingTemplate"
            class="px-5 py-2 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-60"
            @click="saveTemplateChange"
          >
            {{ savingTemplate ? 'Updating...' : 'Apply Template' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Edit Event Modal (Details + Schedule + KHQR Digital Gift) -->
    <div
      v-if="editEventTarget"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="editEventTarget = null"
    >
      <div
        class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-h-[90vh] flex flex-col overflow-hidden my-auto transition-all"
        :class="showEditPreview ? 'max-w-6xl' : 'max-w-3xl'"
      >
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <div>
            <h2 class="text-lg font-extrabold text-slate-900">Edit Event Details</h2>
            <p class="text-xs text-slate-500 kh-text">Update couple &amp; parents info, schedule, photos, and KHQR Digital Gift (ចងដៃ).</p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button
              type="button"
              class="px-3.5 py-2 rounded-xl text-xs font-bold border transition"
              :class="showEditPreview ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'"
              @click="showEditPreview = !showEditPreview"
            >
              {{ showEditPreview ? 'Hide Live Preview' : 'Live Card Preview' }}
            </button>
            <button
              type="button"
              class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold"
              @click="editEventTarget = null"
            >
              ✕
            </button>
          </div>
        </div>

        <div class="overflow-y-auto p-6" :class="showEditPreview ? 'grid lg:grid-cols-12 gap-6 items-start' : ''">
        <form class="space-y-6" :class="showEditPreview ? 'lg:col-span-7' : ''" @submit.prevent="saveEventEdits">
          <!-- Basic Details -->
          <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">
                Event Title <span class="text-red-500">*</span>
              </label>
              <input
                v-model="editForm.title"
                required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Event Type</label>
              <select
                v-model="editForm.eventType"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              >
                <option value="Wedding">Wedding (ពិធីមង្គលការ)</option>
                <option value="Engagement">Engagement (ពិធីភ្ជាប់ពាក្យ)</option>
                <option value="Birthday">Birthday (ពិធីខួបកំណើត)</option>
                <option value="Housewarming">Housewarming (ពិធីឡើងផ្ទះថ្មី)</option>
                <option value="Corporate">Corporate / Gala</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Host Line</label>
              <input
                v-model="editForm.hostLine"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Event Date &amp; Time</label>
              <input
                v-model="editForm.eventDate"
                type="datetime-local"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Venue Name</label>
              <input
                v-model="editForm.venueName"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Venue Address</label>
              <input
                v-model="editForm.venueAddress"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps URL</label>
              <input
                v-model="editForm.mapUrl"
                type="url"
                placeholder="https://maps.google.com/?q=..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>

            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">Greeting Text (Khmer / EN)</label>
              <textarea
                v-model="editForm.greetingText"
                rows="3"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
              />
            </div>
          </div>

          <!-- Wedding Couple & Parents Details -->
          <div class="rounded-2xl border border-amber-200/80 bg-amber-50/50 p-4 space-y-3">
            <div>
              <h3 class="text-sm font-extrabold text-amber-900 kh-text">ព័ត៌មានគូស្វាមីភរិយា និងមាតាបិតា &bull; Couple &amp; Parents</h3>
              <p class="text-[11px] text-slate-500">Directly updates the Groom, Bride, Parents, and Khmer Ceremony Date on the invitation card.</p>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Groom Name (កូនកម្លោះ)</label>
                <input v-model="editForm.weddingDetails.groomName" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Bride Name (កូនក្រមុំ)</label>
                <input v-model="editForm.weddingDetails.brideName" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Father Name (ឪពុក កូនកម្លោះ)</label>
                <input v-model="editForm.weddingDetails.groomFather" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Mother Name (ម្តាយ កូនកម្លោះ)</label>
                <input v-model="editForm.weddingDetails.groomMother" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Father Name (ឪពុក កូនក្រមុំ)</label>
                <input v-model="editForm.weddingDetails.brideFather" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Mother Name (ម្តាយ កូនក្រមុំ)</label>
                <input v-model="editForm.weddingDetails.brideMother" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
              <div class="sm:col-span-2">
                <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Ceremony Date Display Text (ថ្ងៃខែឆ្នាំពិធី)</label>
                <input v-model="editForm.weddingDetails.ceremonyDateKh" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
            </div>
          </div>

          <!-- Schedule Items Editor -->
          <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
              <div>
                <h3 class="text-sm font-extrabold text-slate-900">Event Schedule (កម្មវិធី)</h3>
                <p class="text-[11px] text-slate-500">Add or remove timeline items displayed on the invitation card.</p>
              </div>
              <button
                type="button"
                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition"
                @click="addScheduleRow"
              >
                + Add Row
              </button>
            </div>

            <div v-if="editForm.schedule.length === 0" class="text-xs text-slate-500 italic py-2">
              No schedule rows added. Click "+ Add Row" to add event timings.
            </div>

            <div v-else class="space-y-2">
              <div
                v-for="(item, index) in editForm.schedule"
                :key="index"
                class="grid grid-cols-12 gap-2 items-center"
              >
                <input
                  v-model="item.time"
                  placeholder="05:00 PM"
                  class="col-span-4 sm:col-span-3 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
                />
                <input
                  v-model="item.title"
                  placeholder="ទទួលស្វាគមន៍ភ្ញៀវកិត្តិយស • Guest Arrival"
                  class="col-span-7 sm:col-span-8 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs kh-text focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-600"
                />
                <button
                  type="button"
                  title="Remove row"
                  class="col-span-1 h-8 rounded-lg text-xs font-bold text-red-600 hover:bg-red-50 flex items-center justify-center"
                  @click="removeScheduleRow(index)"
                >
                  ✕
                </button>
              </div>
            </div>
          </div>

          <!-- KHQR Digital Gift (ចងដៃ) Section -->
          <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/40 p-4 space-y-4">
            <div class="flex items-center justify-between gap-3">
              <div>
                <h3 class="text-sm font-extrabold text-slate-900 kh-text">
                  KHQR Digital Gift (ចងដៃតាម QR)
                </h3>
                <p class="text-[11px] text-slate-600 kh-text">
                  Allow guests to send digital wedding/event blessings via ABA / ACLEDA / KHQR.
                </p>
              </div>
              <label class="inline-flex items-center gap-2 text-xs font-bold text-emerald-800 cursor-pointer select-none">
                <input
                  v-model="editForm.khqrGift.enabled"
                  type="checkbox"
                  class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500"
                />
                <span>{{ editForm.khqrGift.enabled ? 'Enabled' : 'Disabled' }}</span>
              </label>
            </div>

            <div v-if="editForm.khqrGift.enabled" class="grid sm:grid-cols-2 gap-3.5 pt-2 border-t border-emerald-200/60">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Bank Name</label>
                <input
                  v-model="editForm.khqrGift.bankName"
                  placeholder="e.g. ABA Bank (KHQR)"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600"
                />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Account Name</label>
                <input
                  v-model="editForm.khqrGift.accountName"
                  placeholder="e.g. SOKHA & DARA"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600"
                />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Account Number</label>
                <input
                  v-model="editForm.khqrGift.accountNumber"
                  placeholder="e.g. 000 123 456"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600"
                />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">KHQR Image (Upload or URL)</label>
                <div class="flex gap-2">
                  <input
                    v-model="editForm.khqrGift.qrImageUrl"
                    type="text"
                    placeholder="/uploads/... or https://..."
                    class="flex-1 px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600"
                  />
                  <label class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-700 text-white hover:bg-emerald-800 cursor-pointer shrink-0 flex items-center">
                    {{ uploadingMedia ? '...' : 'Upload' }}
                    <input type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="onUploadKhqr" />
                  </label>
                </div>
              </div>
              <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Gift Note (Khmer / EN)</label>
                <input
                  v-model="editForm.khqrGift.note"
                  placeholder="សូមអរគុណទុកជាមុនសម្រាប់ទឹកចិត្ត និងពាក្យជូនពរដ៏ប្រសើរ!"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm kh-text focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600"
                />
              </div>
            </div>
          </div>

          <!-- Replace Template Photos & Background Music Upload -->
          <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 space-y-4">
            <div>
              <div class="flex items-center justify-between gap-2 mb-2">
                <div>
                  <h3 class="text-sm font-extrabold text-slate-900 kh-text">Replace Template Photos (ប្តូររូបភាពក្នុងធៀប)</h3>
                  <p class="text-[11px] text-slate-500">
                    Uploaded photos directly replace template sample images: #1 Hero Cover, #2 Love Story, Last Closing, and Gallery.
                  </p>
                </div>
                <label class="px-3.5 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer shrink-0">
                  {{ uploadingMedia ? (galleryUploadProgress || 'Uploading...') : '+ Upload Photos' }}
                  <input type="file" accept="image/*" multiple class="hidden" @change="onUploadGallery" />
                </label>
              </div>
              <div v-if="editForm.galleryImages.length" class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2">
                <div v-for="(img, idx) in editForm.galleryImages" :key="idx" class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm flex flex-col">
                  <div class="relative aspect-[4/3] bg-slate-100">
                    <img :src="img" alt="Template replacement photo" class="w-full h-full object-cover" />
                    <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md bg-slate-900/80 text-white text-[10px] font-bold backdrop-blur-sm">
                      {{ getGallerySlotLabel(idx, editForm.galleryImages.length) }}
                    </span>
                    <button
                      type="button"
                      title="Remove photo"
                      class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-red-600 text-white text-xs font-bold opacity-90 hover:opacity-100"
                      @click="removeGalleryPhoto(idx)"
                    >
                      &times;
                    </button>
                    <div v-if="editForm.galleryImages.length > 1" class="absolute bottom-1.5 inset-x-1.5 flex items-center justify-between gap-1">
                      <button
                        type="button"
                        :disabled="idx === 0"
                        class="px-2 py-0.5 rounded-md bg-white/90 text-slate-800 text-[10px] font-bold shadow disabled:opacity-40 hover:bg-white"
                        @click="moveGalleryPhoto(idx, -1)"
                      >
                        &larr;
                      </button>
                      <button
                        type="button"
                        :disabled="idx === editForm.galleryImages.length - 1"
                        class="px-2 py-0.5 rounded-md bg-white/90 text-slate-800 text-[10px] font-bold shadow disabled:opacity-40 hover:bg-white"
                        @click="moveGalleryPhoto(idx, 1)"
                      >
                        &rarr;
                      </button>
                    </div>
                  </div>
                  <div v-if="editForm.weddingDetails.photoMoments[idx]" class="p-2.5 space-y-1.5 bg-white">
                    <input
                      v-model="editForm.weddingDetails.photoMoments[idx].title"
                      type="text"
                      :placeholder="`Moment ${idx + 1} title`"
                      class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold kh-text"
                    />
                    <input
                      v-model="editForm.weddingDetails.photoMoments[idx].caption"
                      type="text"
                      placeholder="Short story or caption for this photo..."
                      class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-[11px] kh-text text-slate-600"
                    />
                  </div>
                </div>
              </div>
            </div>

            <div class="pt-3 border-t border-slate-200">
              <label class="block text-xs font-bold text-slate-700 mb-1">Background Music (.mp3 Upload or URL)</label>
              <div class="flex gap-2">
                <input
                  v-model="editForm.bgMusicUrl"
                  type="text"
                  placeholder="/uploads/wedding-song.mp3"
                  class="flex-1 px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm"
                />
                <label class="px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-800 text-white hover:bg-slate-900 cursor-pointer shrink-0 flex items-center">
                  {{ uploadingMedia ? '...' : 'Upload MP3' }}
                  <input type="file" accept="audio/mpeg,audio/mp3" class="hidden" @change="onUploadMusic" />
                </label>
              </div>
            </div>
          </div>

          <!-- Optional Telegram Instant RSVP Alerts -->
          <div class="rounded-2xl border border-sky-200 bg-sky-50/50 p-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div>
                <h3 class="text-sm font-extrabold text-sky-900">Telegram Instant RSVP Alerts (Optional)</h3>
                <p class="text-[11px] text-slate-600">Get an instant Telegram message whenever a guest confirms attendance or writes a wish.</p>
              </div>
              <button
                type="button"
                :disabled="testingTelegram || !editForm.telegramBotToken || !editForm.telegramChatId"
                class="px-3 py-1.5 rounded-xl text-xs font-bold bg-sky-700 text-white hover:bg-sky-800 disabled:opacity-50"
                @click="sendTelegramTest"
              >
                {{ testingTelegram ? 'Sending...' : 'Send Test Alert' }}
              </button>
            </div>
            <div class="grid sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Bot Token (from @BotFather)</label>
                <input
                  v-model="editForm.telegramBotToken"
                  type="password"
                  autocomplete="off"
                  placeholder="123456:ABC-DEF..."
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono"
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">Telegram Chat ID</label>
                <input
                  v-model="editForm.telegramChatId"
                  type="text"
                  placeholder="e.g. 987654321"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono"
                />
              </div>
            </div>
            <p v-if="telegramTestMsg" class="text-xs font-bold text-sky-800">{{ telegramTestMsg }}</p>
          </div>

          <p v-if="editFormError" class="text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-xl px-3.5 py-2.5">
            {{ editFormError }}
          </p>

          <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
              @click="editEventTarget = null"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="savingEdit"
              class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-60 shadow-sm transition"
            >
              {{ savingEdit ? 'Saving...' : 'Save Event Changes' }}
            </button>
          </div>
        </form>

        <!-- Live Mobile Preview Pane -->
        <div v-if="showEditPreview && editEventTemplate" class="lg:col-span-5 lg:sticky lg:top-0">
          <div class="rounded-2xl bg-slate-900 p-3 shadow-xl">
            <div class="flex items-center justify-between px-2 pb-2 text-[11px] font-bold text-slate-300">
              <span>Live Mobile Preview</span>
              <span class="text-amber-300 truncate max-w-[180px]">{{ editEventTemplate.name }}</span>
            </div>
            <div class="rounded-2xl overflow-hidden bg-white h-[560px]">
              <iframe
                v-if="editLivePreviewUrl"
                :key="editLivePreviewUrl"
                :src="editLivePreviewUrl"
                title="Live Edit Event Preview"
                class="w-full h-full border-0"
              />
              <div v-else class="h-full overflow-y-auto">
                <InvitationCardRenderer
                  :config="editEventTemplate.uiConfig"
                  :event-title="editForm.title"
                  :host-line="editForm.hostLine"
                  :event-date="editForm.eventDate"
                  :venue-name="editForm.venueName"
                  :venue-address="editForm.venueAddress"
                  :greeting-text="editForm.greetingText"
                  :schedule="editForm.schedule"
                  :khqr-gift="editForm.khqrGift"
                  :wedding-details="editForm.weddingDetails"
                  :gallery-images="editForm.galleryImages"
                  guest-display-name="លោក / លោកស្រី ភ្ញៀវកិត្តិយស"
                  :compact="true"
                />
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>
    </div>

    <!-- Delete Event Confirmation Modal -->
    <div
      v-if="deleteTarget"
      class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4"
      @click.self="deleteTarget = null"
    >
      <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6">
        <h3 class="text-lg font-extrabold text-slate-900 mb-2">Delete Event?</h3>
        <p class="text-sm text-slate-600 mb-5 kh-text">
          Are you sure you want to delete <strong class="text-slate-900">{{ deleteTarget.title }}</strong>?
          All {{ deleteTarget.stats.total }} guest record(s) under this event will also be permanently removed.
        </p>
        <div class="flex items-center justify-end gap-2.5">
          <button
            type="button"
            class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100"
            @click="deleteTarget = null"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="deleting"
            class="px-5 py-2 rounded-xl text-sm font-bold bg-red-600 text-white hover:bg-red-700 disabled:opacity-60"
            @click="executeDeleteEvent"
          >
            {{ deleting ? 'Deleting...' : 'Delete Event' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { EventScheduleItem, InvitationEvent, InvitationTemplate, KhqrGiftInfo } from '~/types/invitation'

interface EventWithStats extends InvitationEvent {
  templateName: string
  stats: {
    total: number
    sent: number
    opened: number
    attending: number
  }
}

useHead({ title: 'My Events — DG Invitation' })

const route = useRoute()
const { user, loaded, fetchUser } = useAuth()
if (import.meta.server) {
  await fetchUser()
}

const events = useState<EventWithStats[]>('dg_dashboard_events', () => [])
const templates = useState<InvitationTemplate[]>('dg_dashboard_templates', () => [])
const loadingEvents = ref(false)
const toast = ref('')
const toastType = ref<'success' | 'error'>('success')

// Create modal state
const showCreateModal = ref(false)
const submitting = ref(false)
const formError = ref('')
const createForm = reactive({
  title: '',
  eventType: 'Wedding',
  hostLine: '',
  eventDate: '2026-12-30T17:00',
  venueName: '',
  venueAddress: '',
  mapUrl: '',
  greetingText: 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមកម្មវិធីដ៏សប្បាយរីករាយនេះ។',
  templateId: ''
})

// Change template modal state
const templateModalEvent = ref<EventWithStats | null>(null)
const selectedTemplateId = ref('')
const savingTemplate = ref(false)

// Edit event modal state
const editEventTarget = ref<EventWithStats | null>(null)
const showEditPreview = ref(false)
const savingEdit = ref(false)
const uploadingMedia = ref(false)
const testingTelegram = ref(false)
const telegramTestMsg = ref('')
const editFormError = ref('')
const editForm = reactive<{
  title: string
  eventType: string
  hostLine: string
  eventDate: string
  venueName: string
  venueAddress: string
  mapUrl: string
  greetingText: string
  schedule: EventScheduleItem[]
  khqrGift: KhqrGiftInfo
  galleryImages: string[]
  bgMusicUrl: string
  telegramBotToken: string
  telegramChatId: string
  weddingDetails: {
    groomName: string
    brideName: string
    groomFather: string
    groomMother: string
    brideFather: string
    brideMother: string
    ceremonyDateKh: string
    photoMoments: Array<{ title: string; caption: string }>
  }
}>({
  title: '',
  eventType: 'Wedding',
  hostLine: '',
  eventDate: '',
  venueName: '',
  venueAddress: '',
  mapUrl: '',
  greetingText: '',
  schedule: [],
  khqrGift: {
    enabled: false,
    bankName: '',
    accountName: '',
    accountNumber: '',
    qrImageUrl: '',
    note: ''
  },
  galleryImages: [],
  bgMusicUrl: '',
  telegramBotToken: '',
  telegramChatId: '',
  weddingDetails: {
    groomName: '',
    brideName: '',
    groomFather: '',
    groomMother: '',
    brideFather: '',
    brideMother: '',
    ceremonyDateKh: '',
    photoMoments: []
  }
})

const editEventTemplate = computed(() => {
  if (!editEventTarget.value) return null
  return templates.value.find(t => t.id === editEventTarget.value?.templateId) || templates.value[0] || null
})

const editLivePreviewUrl = computed(() => {
  const url = editEventTemplate.value?.uiConfig?.customHtmlUrl
  if (!url) return ''
  const q = new URLSearchParams()
  q.set('guest', 'លោក / លោកស្រី ភ្ញៀវកិត្តិយស')
  const host = [editForm.weddingDetails.groomName, editForm.weddingDetails.brideName].filter(Boolean).join(' & ') || editForm.hostLine
  if (host) q.set('host', host)
  if (editForm.weddingDetails.groomName) q.set('groom', editForm.weddingDetails.groomName)
  if (editForm.weddingDetails.brideName) q.set('bride', editForm.weddingDetails.brideName)
  if (editForm.venueName) q.set('venue', editForm.venueName)
  if (editForm.venueAddress) q.set('address', editForm.venueAddress)
  if (editForm.mapUrl) q.set('mapUrl', editForm.mapUrl)
  if (editForm.greetingText) q.set('greeting', editForm.greetingText)
  if (editForm.eventDate) q.set('isoDate', editForm.eventDate)
  if (editForm.weddingDetails.ceremonyDateKh) q.set('date', editForm.weddingDetails.ceremonyDateKh)
  if (editForm.weddingDetails.groomFather) q.set('gf', editForm.weddingDetails.groomFather)
  if (editForm.weddingDetails.groomMother) q.set('gm', editForm.weddingDetails.groomMother)
  if (editForm.weddingDetails.brideFather) q.set('bf', editForm.weddingDetails.brideFather)
  if (editForm.weddingDetails.brideMother) q.set('bm', editForm.weddingDetails.brideMother)
  if (editForm.galleryImages.length) q.set('gallery', editForm.galleryImages.join(','))
  if (editForm.weddingDetails.photoMoments.length) {
    q.set('moments', JSON.stringify(editForm.weddingDetails.photoMoments.map(m => ({ t: m.title || '', c: m.caption || '' }))))
  }
  return `${url}?${q.toString()}`
})

// Delete event modal state
const deleteTarget = ref<EventWithStats | null>(null)
const deleting = ref(false)

const aggregateStats = computed(() => {
  return events.value.reduce(
    (acc, ev) => {
      acc.total += ev.stats.total
      acc.sent += ev.stats.sent
      acc.opened += ev.stats.opened
      acc.attending += ev.stats.attending
      return acc
    },
    { total: 0, sent: 0, opened: 0, attending: 0 }
  )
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

function getTemplateColor(templateId: string, key: 'primary' | 'accent' | 'background' | 'surface' | 'text') {
  const found = templates.value.find(t => t.id === templateId)
  return found?.uiConfig?.colors?.[key] || '#1d4ed8'
}

function formatDate(dateStr: string) {
  if (!dateStr) return 'TBD'
  const [datePart, timePart] = dateStr.split('T')
  const parts = datePart?.split('-')
  if (!parts || parts.length !== 3) return dateStr
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
  const m = Number(parts[1]) - 1
  const d = Number(parts[2])
  if (m < 0 || m > 11 || Number.isNaN(d)) return dateStr
  return `${months[m]} ${d}, ${parts[0]}${timePart ? ` • ${timePart.slice(0, 5)}` : ''}`
}

async function loadData() {
  if (!user.value) return
  loadingEvents.value = true
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const [eventsRes, templatesRes] = await Promise.all([
      $fetch<{ events: EventWithStats[] }>('/api/events', { headers }),
      $fetch<{ templates: InvitationTemplate[] }>('/api/templates', { headers })
    ])
    events.value = eventsRes.events || []
    templates.value = templatesRes.templates || []
    if (!createForm.templateId && templates.value.length > 0) {
      createForm.templateId = templates.value[0].id
    }
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Failed to load events.', 'error')
  } finally {
    loadingEvents.value = false
  }
}

function openCreateModal() {
  formError.value = ''
  createForm.title = ''
  createForm.eventType = 'Wedding'
  createForm.hostLine = user.value?.name || ''
  createForm.eventDate = '2026-12-30T17:00'
  createForm.venueName = ''
  createForm.venueAddress = ''
  createForm.mapUrl = ''
  createForm.greetingText = 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមកម្មវិធីដ៏សប្បាយរីករាយនេះ។'
  createForm.templateId = templates.value[0]?.id || ''
  showCreateModal.value = true
}

async function createEvent() {
  if (!createForm.title.trim()) {
    formError.value = 'Event title is required.'
    return
  }
  submitting.value = true
  formError.value = ''
  try {
    await $fetch('/api/events', {
      method: 'POST',
      body: {
        title: createForm.title.trim(),
        eventType: createForm.eventType,
        hostLine: createForm.hostLine.trim(),
        eventDate: createForm.eventDate,
        venueName: createForm.venueName.trim(),
        venueAddress: createForm.venueAddress.trim(),
        mapUrl: createForm.mapUrl.trim(),
        greetingText: createForm.greetingText.trim(),
        templateId: createForm.templateId
      }
    })
    showCreateModal.value = false
    await loadData()
    showToast('Event created successfully!')
  } catch (err: any) {
    formError.value = err?.data?.statusMessage || 'Could not create event.'
  } finally {
    submitting.value = false
  }
}

function openChangeTemplateModal(ev: EventWithStats) {
  templateModalEvent.value = ev
  selectedTemplateId.value = ev.templateId
}

async function saveTemplateChange() {
  if (!templateModalEvent.value || !selectedTemplateId.value) return
  savingTemplate.value = true
  try {
    await $fetch(`/api/events/${templateModalEvent.value.id}`, {
      method: 'PUT',
      body: { templateId: selectedTemplateId.value }
    })
    templateModalEvent.value = null
    await loadData()
    showToast('Invitation template updated.')
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Failed to update template.', 'error')
  } finally {
    savingTemplate.value = false
  }
}

function openEditEventModal(ev: EventWithStats) {
  editEventTarget.value = ev
  editFormError.value = ''
  editForm.title = ev.title || ''
  editForm.eventType = ev.eventType || 'Wedding'
  editForm.hostLine = ev.hostLine || ''
  editForm.eventDate = ev.eventDate || ''
  editForm.venueName = ev.venueName || ''
  editForm.venueAddress = ev.venueAddress || ''
  editForm.mapUrl = ev.mapUrl || ''
  editForm.greetingText = ev.greetingText || ''
  editForm.schedule = Array.isArray(ev.schedule)
    ? ev.schedule.map(s => ({ time: s.time || '', title: s.title || '' }))
    : []
  editForm.khqrGift = {
    enabled: Boolean(ev.khqrGift?.enabled),
    bankName: ev.khqrGift?.bankName || '',
    accountName: ev.khqrGift?.accountName || '',
    accountNumber: ev.khqrGift?.accountNumber || '',
    qrImageUrl: ev.khqrGift?.qrImageUrl || '',
    note: ev.khqrGift?.note || ''
  }
  editForm.galleryImages = Array.isArray(ev.galleryImages) ? [...ev.galleryImages] : []
  editForm.bgMusicUrl = ev.bgMusicUrl || ''
  editForm.telegramBotToken = ev.telegramBotToken || ''
  editForm.telegramChatId = ev.telegramChatId || ''
  telegramTestMsg.value = ''
  const existingMoments = Array.isArray(ev.weddingDetails?.photoMoments) ? ev.weddingDetails.photoMoments : []
  editForm.weddingDetails = {
    groomName: ev.weddingDetails?.groomName || '',
    brideName: ev.weddingDetails?.brideName || '',
    groomFather: ev.weddingDetails?.groomFather || '',
    groomMother: ev.weddingDetails?.groomMother || '',
    brideFather: ev.weddingDetails?.brideFather || '',
    brideMother: ev.weddingDetails?.brideMother || '',
    ceremonyDateKh: ev.weddingDetails?.ceremonyDateKh || '',
    photoMoments: editForm.galleryImages.map((_, i) => ({
      title: existingMoments[i]?.title || `Moment ${i + 1}`,
      caption: existingMoments[i]?.caption || ''
    }))
  }
}

async function uploadMediaFile(file: File): Promise<string | null> {
  uploadingMedia.value = true
  editFormError.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    const res = await $fetch<{ url: string }>('/api/upload', {
      method: 'POST',
      body: fd
    })
    return res.url
  } catch (err: any) {
    editFormError.value = err?.data?.statusMessage || 'File upload failed.'
    return null
  } finally {
    uploadingMedia.value = false
  }
}

async function onUploadKhqr(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  const url = await uploadMediaFile(file)
  if (url) editForm.khqrGift.qrImageUrl = url
  input.value = ''
}

const galleryUploadProgress = ref('')
const { uploadMultipleImages } = useImageUpload()

async function onUploadGallery(e: Event) {
  const input = e.target as HTMLInputElement
  const files = Array.from(input.files || [])
  if (!files.length) return
  uploadingMedia.value = true
  galleryUploadProgress.value = `Uploading 1 / ${files.length}...`
  try {
    const { urls, failedCount, lastError } = await uploadMultipleImages(files, (curr, total) => {
      galleryUploadProgress.value = `Uploading ${curr} / ${total}...`
    })
    for (const url of urls) {
      const nextNum = editForm.galleryImages.length + 1
      editForm.galleryImages.push(url)
      editForm.weddingDetails.photoMoments.push({ title: `Moment ${nextNum}`, caption: '' })
    }
    if (failedCount > 0) {
      formError.value = `Uploaded ${urls.length} of ${files.length} photos (${failedCount} failed: ${lastError}).`
    }
  } finally {
    uploadingMedia.value = false
    galleryUploadProgress.value = ''
    input.value = ''
  }
}

function getGallerySlotLabel(idx: number, total: number) {
  if (idx === 0) return '1. Hero Cover'
  if (idx === 1) return '2. Love Story'
  if (idx === total - 1 && total > 2) return `${idx + 1}. Closing`
  return `${idx + 1}. Gallery`
}

function removeGalleryPhoto(idx: number) {
  editForm.galleryImages.splice(idx, 1)
  editForm.weddingDetails.photoMoments.splice(idx, 1)
}

function moveGalleryPhoto(idx: number, delta: number) {
  const target = idx + delta
  if (target < 0 || target >= editForm.galleryImages.length) return
  const list = editForm.galleryImages
  const tmp = list[idx]
  list[idx] = list[target]
  list[target] = tmp
  const moments = editForm.weddingDetails.photoMoments
  if (moments[idx] && moments[target]) {
    const mTmp = moments[idx]
    moments[idx] = moments[target]
    moments[target] = mTmp
  }
}

async function onUploadMusic(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  const url = await uploadMediaFile(file)
  if (url) editForm.bgMusicUrl = url
  input.value = ''
}

function addScheduleRow() {
  editForm.schedule.push({ time: '', title: '' })
}

function removeScheduleRow(index: number) {
  editForm.schedule.splice(index, 1)
}

async function saveEventEdits() {
  if (!editEventTarget.value) return
  if (!editForm.title.trim()) {
    editFormError.value = 'Event title is required.'
    return
  }
  savingEdit.value = true
  editFormError.value = ''
  try {
    const cleanSchedule = editForm.schedule
      .map(s => ({ time: s.time.trim(), title: s.title.trim() }))
      .filter(s => s.time || s.title)

    await $fetch(`/api/events/${editEventTarget.value.id}`, {
      method: 'PUT',
      body: {
        title: editForm.title.trim(),
        eventType: editForm.eventType,
        hostLine: editForm.hostLine.trim(),
        eventDate: editForm.eventDate,
        venueName: editForm.venueName.trim(),
        venueAddress: editForm.venueAddress.trim(),
        mapUrl: editForm.mapUrl.trim(),
        greetingText: editForm.greetingText.trim(),
        schedule: cleanSchedule,
        khqrGift: {
          enabled: editForm.khqrGift.enabled,
          bankName: editForm.khqrGift.bankName.trim(),
          accountName: editForm.khqrGift.accountName.trim(),
          accountNumber: editForm.khqrGift.accountNumber.trim(),
          qrImageUrl: editForm.khqrGift.qrImageUrl.trim(),
          note: editForm.khqrGift.note.trim()
        },
        galleryImages: editForm.galleryImages,
        bgMusicUrl: editForm.bgMusicUrl.trim(),
        telegramBotToken: editForm.telegramBotToken.trim(),
        telegramChatId: editForm.telegramChatId.trim(),
        weddingDetails: {
          groomName: editForm.weddingDetails.groomName.trim(),
          brideName: editForm.weddingDetails.brideName.trim(),
          groomFather: editForm.weddingDetails.groomFather.trim(),
          groomMother: editForm.weddingDetails.groomMother.trim(),
          brideFather: editForm.weddingDetails.brideFather.trim(),
          brideMother: editForm.weddingDetails.brideMother.trim(),
          ceremonyDateKh: editForm.weddingDetails.ceremonyDateKh.trim(),
          photoMoments: editForm.weddingDetails.photoMoments.map((m, i) => ({
            title: (m.title || '').trim() || `Moment ${i + 1}`,
            caption: (m.caption || '').trim()
          }))
        }
      }
    })
    editEventTarget.value = null
    await loadData()
    showToast('Event details updated successfully!')
  } catch (err: any) {
    editFormError.value = err?.data?.statusMessage || 'Failed to update event.'
  } finally {
    savingEdit.value = false
  }
}

async function sendTelegramTest() {
  if (!editEventTarget.value) return
  testingTelegram.value = true
  telegramTestMsg.value = ''
  editFormError.value = ''
  try {
    const res = await $fetch<{ message: string }>(`/api/events/${editEventTarget.value.id}/telegram-test`, {
      method: 'POST',
      body: {
        telegramBotToken: editForm.telegramBotToken.trim(),
        telegramChatId: editForm.telegramChatId.trim()
      }
    })
    telegramTestMsg.value = res.message || 'Test message sent!'
  } catch (err: any) {
    editFormError.value = err?.data?.statusMessage || 'Telegram test failed.'
  } finally {
    testingTelegram.value = false
  }
}

function confirmDeleteEvent(ev: EventWithStats) {
  deleteTarget.value = ev
}

async function executeDeleteEvent() {
  if (!deleteTarget.value) return
  deleting.value = true
  try {
    const id = deleteTarget.value.id
    await $fetch(`/api/events/${id}`, { method: 'DELETE' })
    events.value = events.value.filter(e => e.id !== id)
    deleteTarget.value = null
    showToast('Event deleted.')
  } catch (err: any) {
    showToast(err?.data?.statusMessage || 'Failed to delete event.', 'error')
  } finally {
    deleting.value = false
  }
}

if (import.meta.server) {
  await loadData()
} else {
  onMounted(async () => {
    await fetchUser()
    await loadData()
    const editId = route.query.edit ? String(route.query.edit) : ''
    if (editId) {
      const target = events.value.find(e => e.id === editId)
      if (target) openEditEventModal(target)
    }
  })
}
</script>
