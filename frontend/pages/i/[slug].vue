<template>
  <div class="min-h-screen w-full">
    <!-- Subtle Preview / Unpaid Watermark Pill (automatically vanishes once Admin approves KHQR payment!) -->
    <div
      v-if="data?.event && (isPreview || !(data.event as any).isPaid)"
      class="fixed top-3 right-3 z-50 flex items-center gap-2 rounded-full bg-slate-900/85 px-3.5 py-1.5 text-xs font-semibold text-white shadow-lg backdrop-blur"
    >
      <span class="h-2 w-2 rounded-full bg-amber-400" />
      <span>{{ !(data.event as any).isPaid ? 'DG.Theabka Free Preview' : 'Preview Mode' }}</span>
    </div>

    <!-- Loading State -->
    <div
      v-if="pending"
      class="min-h-screen flex items-center justify-center bg-slate-50 px-6 py-12"
    >
      <div class="text-center space-y-3">
        <div class="mx-auto h-10 w-10 animate-spin rounded-full border-4 border-amber-500 border-t-transparent" />
        <p class="text-sm font-medium text-slate-600 kh-text">
          កំពុងផ្ទុកលិខិតអញ្ជើញ... &bull; Loading invitation...
        </p>
      </div>
    </div>

    <!-- 404 / Not Found State -->
    <div
      v-else-if="error || !data?.event || !data?.template"
      class="min-h-screen flex items-center justify-center bg-gradient-to-b from-slate-50 to-slate-100 px-5 py-12"
    >
      <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
          <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
        </div>
        <h1 class="text-xl font-bold text-slate-900 kh-text mb-2">
          រកមិនឃើញលិខិតអញ្ជើញ
        </h1>
        <p class="text-sm font-semibold text-slate-700 mb-2">
          Invitation Not Found
        </p>
        <p class="text-xs leading-relaxed text-slate-500 kh-text mb-6">
          តំណភ្ជាប់លិខិតអញ្ជើញនេះមិនត្រឹមត្រូវ ឬត្រូវបានដកចេញ។ សូមពិនិត្យតំណភ្ជាប់របស់អ្នកម្តងទៀត។
          <br>
          This invitation link may be invalid or no longer available.
        </p>
        <NuxtLink
          to="/"
          class="inline-flex items-center justify-center rounded-full bg-slate-900 px-6 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800"
        >
          &larr; Back to Home
        </NuxtLink>
      </div>
    </div>

    <!-- Custom Full HTML Luxury Suite Template (e.g. Royal Burgundy Luxury Suite) -->
    <div v-else-if="data.template.uiConfig.customHtmlUrl" class="min-h-screen w-full bg-[#24060c]">
      <iframe
        :src="customTemplateSrc"
        class="w-full h-screen border-0 block"
        :title="data.event.title"
      />

      <!-- Quick-Jump Floating Button (bottom-left so it never overlaps right-side music toggle) -->
      <a
        href="#dg-live-rsvp"
        class="fixed bottom-5 left-5 z-40 inline-flex items-center gap-2 rounded-full border border-amber-300/60 bg-[#3a0a14]/90 px-4 py-2.5 text-xs font-extrabold text-amber-200 shadow-2xl backdrop-blur hover:bg-amber-600 hover:text-white transition kh-text"
      >
        <span>&#10022; បញ្ជាក់ការចូលរួម &amp; ជូនពរ</span>
        <span class="opacity-85">&bull; RSVP &darr;</span>
      </a>

      <!-- Real MySQL-Backed KHQR Digital Gift + RSVP + Wishes Wall below the Full Suite -->
      <div id="dg-live-rsvp" class="max-w-xl mx-auto px-4 py-12 space-y-6 text-amber-50">
        <!-- KHQR Digital Gift Section -->
        <div
          v-if="data.event.khqrGift?.enabled"
          class="rounded-3xl border border-amber-400/40 bg-[#350912] p-7 text-center shadow-2xl"
        >
          <p class="text-[11px] font-extrabold uppercase tracking-widest text-amber-300 kh-text">
            &#10022; ចងដៃឌីជីថល &bull; DIGITAL GIFT (KHQR) &#10022;
          </p>
          <h2 class="text-xl font-bold text-white mt-1.5 kh-text">
            {{ data.event.khqrGift.bankName || 'ABA / KHQR' }}
          </h2>
          <p v-if="data.event.khqrGift.accountName" class="text-sm font-semibold text-amber-200 mt-1">
            {{ data.event.khqrGift.accountName }}
          </p>
          <p v-if="data.event.khqrGift.accountNumber" class="text-xs font-mono text-amber-300/90 mt-0.5">
            {{ data.event.khqrGift.accountNumber }}
          </p>
          <div v-if="data.event.khqrGift.qrImageUrl" class="my-4 inline-block rounded-2xl bg-white p-3.5 shadow-lg">
            <img :src="data.event.khqrGift.qrImageUrl" alt="KHQR Digital Gift" class="w-48 h-48 object-contain" />
          </div>
          <p v-if="data.event.khqrGift.note" class="text-xs text-amber-100/85 kh-text">
            {{ data.event.khqrGift.note }}
          </p>
        </div>

        <!-- Database-Backed RSVP & Wishes Card (Warm Ivory & Royal Gold) -->
        <div class="rounded-3xl border-2 border-amber-400/50 bg-[#FDF9F1] text-[#2B1418] p-6 sm:p-8 shadow-2xl space-y-5">
          <div class="text-center">
            <span class="text-[11px] font-extrabold uppercase tracking-widest text-amber-700 kh-text">
              ភ្ញៀវកិត្តិយស៖ {{ guestDisplayName }}
            </span>
            <h2 class="text-xl font-extrabold text-slate-900 mt-1 kh-text">
              បញ្ជាក់ការចូលរួម &amp; ផ្ញើពាក្យជូនពរ &bull; RSVP &amp; Wishes
            </h2>
            <p class="text-xs text-slate-500 mt-1 kh-text">
              {{ data.event.title }} &bull; {{ data.event.venueName }}
            </p>
          </div>

          <div v-if="activeGuest" class="space-y-4">
            <div
              v-if="activeGuest.rsvp"
              class="rounded-2xl border border-emerald-200 bg-emerald-50 p-3.5 flex items-center justify-between gap-2 text-xs"
            >
              <div class="kh-text font-bold text-emerald-800">
                ✓ {{ activeGuest.rsvp.attendance === 'attending' ? `បានបញ្ជាក់ចូលរួម (${activeGuest.rsvp.guestsCount} នាក់)` : 'បានជូនដំណឹងថាមិនអាចចូលរួម' }}
              </div>
              <button
                type="button"
                class="px-3 py-1 rounded-full bg-white border border-emerald-300 text-emerald-800 font-bold hover:bg-emerald-100"
                @click="isEditingRsvp = !isEditingRsvp"
              >
                {{ isEditingRsvp ? 'Close' : 'Update' }}
              </button>
            </div>

            <form v-if="!activeGuest.rsvp || isEditingRsvp" class="space-y-3.5" @submit.prevent="submitRsvp">
              <div class="grid grid-cols-2 gap-2.5">
                <button
                  type="button"
                  class="rounded-xl border px-3 py-2.5 text-xs font-bold kh-text transition"
                  :class="form.attendance === 'attending' ? 'bg-amber-700 border-amber-700 text-white' : 'bg-slate-50 border-slate-200 text-slate-700'"
                  @click="form.attendance = 'attending'"
                >
                  នឹងចូលរួម &bull; Attending
                </button>
                <button
                  type="button"
                  class="rounded-xl border px-3 py-2.5 text-xs font-bold kh-text transition"
                  :class="form.attendance === 'declined' ? 'bg-slate-800 border-slate-800 text-white' : 'bg-slate-50 border-slate-200 text-slate-700'"
                  @click="form.attendance = 'declined'"
                >
                  សុំអភ័យទោស &bull; Declined
                </button>
              </div>

              <div v-if="form.attendance === 'attending'" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2">
                <span class="text-xs font-bold text-slate-700 kh-text">ចំនួនភ្ញៀវ (Max {{ maxPax }})</span>
                <div class="flex items-center gap-3">
                  <button type="button" class="w-7 h-7 rounded-lg bg-white border border-slate-300 font-bold" :disabled="form.guestsCount <= 1" @click="form.guestsCount = Math.max(1, form.guestsCount - 1)">-</button>
                  <span class="font-extrabold text-sm">{{ form.guestsCount }}</span>
                  <button type="button" class="w-7 h-7 rounded-lg bg-white border border-slate-300 font-bold" :disabled="form.guestsCount >= maxPax" @click="form.guestsCount = Math.min(maxPax, form.guestsCount + 1)">+</button>
                </div>
              </div>

              <textarea
                v-model="form.wishMessage"
                rows="3"
                maxlength="500"
                placeholder="សរសេរពាក្យជូនពរគូស្វាមីភរិយាថ្មីនៅទីនេះ... • Write your congratulatory wish..."
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm kh-text"
              />

              <p v-if="submitError" class="text-xs font-bold text-red-600">{{ submitError }}</p>
              <p v-if="submitSuccess" class="text-xs font-bold text-emerald-700">{{ submitSuccess }}</p>

              <button
                type="submit"
                :disabled="submitting"
                class="w-full py-3 rounded-xl bg-amber-700 text-white text-sm font-extrabold hover:bg-amber-800 disabled:opacity-50 kh-text"
              >
                {{ submitting ? 'កំពុងផ្ញើ...' : 'ផ្ញើការបញ្ជាក់ & ពាក្យជូនពរ • Submit RSVP' }}
              </button>
            </form>
          </div>
          <div v-else class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-center text-xs text-slate-600 kh-text">
            សូមបើកតាមតំណភ្ជាប់ផ្ទាល់ខ្លួនរបស់អ្នក ដើម្បីបញ្ជាក់ការចូលរួម (RSVP)។<br>
            Open your personal invitation link to submit your RSVP &amp; wish.
          </div>

          <!-- Wishes Wall -->
          <div v-if="wishesList.length" class="pt-4 border-t border-slate-100 space-y-2.5">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500 kh-text">
              ពាក្យជូនពរពីភ្ញៀវ ({{ wishesList.length }}) &bull; Guest Wishes
            </h3>
            <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
              <div v-for="w in wishesList" :key="w.id" class="rounded-xl bg-amber-50/70 border border-amber-100 p-3 text-left">
                <div class="text-xs font-extrabold text-amber-900 kh-text">{{ w.name }}</div>
                <p class="text-xs text-slate-700 mt-0.5 kh-text">{{ w.wishMessage }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Public Personalized Invitation Card -->
    <InvitationCardRenderer
      v-else
      :config="data.template.uiConfig"
      :event-title="data.event.title"
      :host-line="data.event.hostLine"
      :wedding-details="data.event.weddingDetails"
      :guest-display-name="guestDisplayName"
      :event-date="data.event.eventDate"
      :venue-name="data.event.venueName"
      :venue-address="data.event.venueAddress"
      :map-url="data.event.mapUrl"
      :greeting-text="data.event.greetingText"
      :schedule="data.event.schedule"
      :khqr-gift="data.event.khqrGift"
      :gallery-images="data.event.galleryImages"
      :bg-music-url="data.event.bgMusicUrl"
    >
      <template #rsvp>
        <div class="space-y-6">
          <!-- RSVP Header -->
          <div class="text-center">
            <h2
              class="text-lg font-bold kh-text"
              :style="{ color: theme.accent }"
            >
              បញ្ជាក់ការចូលរួម &bull; RSVP
            </h2>
            <p class="mt-1 text-xs opacity-75 kh-text">
              សូមបញ្ជាក់ការចូលរួម និងផ្ញើពាក្យជូនពរដ៏មានន័យ
            </p>
          </div>

          <!-- Personalized Guest RSVP Form -->
          <div v-if="activeGuest" class="space-y-4">
            <!-- Already Responded Confirmation Banner -->
            <div
              v-if="activeGuest.rsvp"
              class="rounded-2xl border p-4 text-left"
              :style="{
                backgroundColor: activeGuest.rsvp.attendance === 'attending'
                  ? `${theme.primary}14`
                  : `${theme.text}0D`,
                borderColor: activeGuest.rsvp.attendance === 'attending'
                  ? `${theme.primary}45`
                  : `${theme.text}25`
              }"
            >
              <div class="flex items-start justify-between gap-3">
                <div>
                  <p class="text-xs font-bold uppercase tracking-wider kh-text" :style="{ color: theme.primary }">
                    {{ activeGuest.rsvp.attendance === 'attending' ? 'បានបញ្ជាក់ការចូលរួម • RSVP Confirmed' : 'បានជូនដំណឹង • Response Recorded' }}
                  </p>
                  <p class="mt-1 text-sm font-semibold kh-text">
                    <template v-if="activeGuest.rsvp.attendance === 'attending'">
                      ចូលរួម ({{ activeGuest.rsvp.guestsCount }} នាក់) &bull; Attending ({{ activeGuest.rsvp.guestsCount }} {{ activeGuest.rsvp.guestsCount > 1 ? 'guests' : 'guest' }})
                    </template>
                    <template v-else>
                      មិនអាចចូលរួមបាន &bull; Unable to Attend
                    </template>
                  </p>
                  <p v-if="activeGuest.rsvp.respondedAt" class="mt-1 text-[11px] opacity-65">
                    Updated {{ formatTimestamp(activeGuest.rsvp.respondedAt) }} &bull; You can update your response below.
                  </p>
                </div>
                <span
                  class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold text-white"
                  :style="{ backgroundColor: theme.primary }"
                >
                  &#10003;
                </span>
              </div>
            </div>

            <form class="space-y-4" @submit.prevent="submitRsvp">
              <!-- Attendance Toggle -->
              <div>
                <label class="mb-2 block text-xs font-bold uppercase tracking-wider opacity-80 kh-text">
                  ស្ថានភាពចូលរួម &bull; Attendance
                </label>
                <div class="grid grid-cols-2 gap-2.5">
                  <button
                    type="button"
                    class="rounded-2xl border px-3 py-3 text-center text-xs sm:text-sm font-bold transition kh-text"
                    :style="form.attendance === 'attending'
                      ? { backgroundColor: theme.primary, borderColor: theme.primary, color: '#ffffff' }
                      : { backgroundColor: theme.background, borderColor: `${theme.primary}30`, color: theme.text }"
                    @click="form.attendance = 'attending'"
                  >
                    <span class="block">ចូលរួម</span>
                    <span class="block text-[11px] font-semibold opacity-90">Attending</span>
                  </button>

                  <button
                    type="button"
                    class="rounded-2xl border px-3 py-3 text-center text-xs sm:text-sm font-bold transition kh-text"
                    :style="form.attendance === 'declined'
                      ? { backgroundColor: theme.accent, borderColor: theme.accent, color: '#ffffff' }
                      : { backgroundColor: theme.background, borderColor: `${theme.primary}30`, color: theme.text }"
                    @click="form.attendance = 'declined'"
                  >
                    <span class="block">សុំអភ័យទោស</span>
                    <span class="block text-[11px] font-semibold opacity-90">Declined</span>
                  </button>
                </div>
              </div>

              <!-- Guest Count (1..maxPax) -->
              <div v-if="form.attendance === 'attending'">
                <div class="mb-2 flex items-center justify-between">
                  <label for="rsvp-guests-count" class="text-xs font-bold uppercase tracking-wider opacity-80 kh-text">
                    ចំនួនភ្ញៀវ &bull; Guest Count
                  </label>
                  <span class="text-[11px] opacity-65 kh-text">
                    អតិបរមា {{ maxPax }} នាក់ &bull; Max {{ maxPax }}
                  </span>
                </div>
                <div
                  class="flex items-center justify-between rounded-2xl border px-3 py-2"
                  :style="{ backgroundColor: theme.background, borderColor: `${theme.primary}30` }"
                >
                  <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-xl border text-base font-bold transition disabled:opacity-35"
                    :style="{ borderColor: `${theme.primary}35`, color: theme.accent }"
                    :disabled="form.guestsCount <= 1"
                    aria-label="Decrease guest count"
                    @click="form.guestsCount = Math.max(1, form.guestsCount - 1)"
                  >
                    &minus;
                  </button>

                  <div id="rsvp-guests-count" class="text-center">
                    <span class="text-lg font-bold" :style="{ color: theme.accent }">{{ form.guestsCount }}</span>
                    <span class="ml-1.5 text-xs opacity-75 kh-text">
                      នាក់ &bull; {{ form.guestsCount > 1 ? 'Guests' : 'Guest' }}
                    </span>
                  </div>

                  <button
                    type="button"
                    class="flex h-9 w-9 items-center justify-center rounded-xl border text-base font-bold transition disabled:opacity-35"
                    :style="{ borderColor: `${theme.primary}35`, color: theme.accent }"
                    :disabled="form.guestsCount >= maxPax"
                    aria-label="Increase guest count"
                    @click="form.guestsCount = Math.min(maxPax, form.guestsCount + 1)"
                  >
                    +
                  </button>
                </div>
              </div>

              <!-- Congratulatory Wish -->
              <div>
                <label for="rsvp-wish" class="mb-2 block text-xs font-bold uppercase tracking-wider opacity-80 kh-text">
                  ពាក្យជូនពរ &bull; Congratulatory Wish
                </label>
                <textarea
                  id="rsvp-wish"
                  v-model="form.wishMessage"
                  rows="3"
                  maxlength="500"
                  placeholder="សរសេរពាក្យជូនពររបស់អ្នកនៅទីនេះ... • Write your congratulatory message here..."
                  class="w-full rounded-2xl border px-4 py-3 text-sm outline-none transition focus:ring-2 kh-text"
                  :style="{
                    backgroundColor: theme.background,
                    borderColor: `${theme.primary}30`,
                    color: theme.text
                  }"
                />
              </div>

              <!-- Submit Feedback -->
              <p
                v-if="submitError"
                class="rounded-xl bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700 kh-text"
              >
                {{ submitError }}
              </p>
              <p
                v-if="submitSuccess"
                class="rounded-xl px-3.5 py-2.5 text-xs font-semibold kh-text"
                :style="{ backgroundColor: `${theme.primary}18`, color: theme.accent }"
              >
                {{ submitSuccess }}
              </p>

              <!-- Submit Button -->
              <button
                type="submit"
                :disabled="submitting"
                class="w-full rounded-full px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:opacity-95 active:scale-[0.99] disabled:opacity-60 kh-text"
                :style="{ backgroundColor: theme.primary }"
              >
                <span v-if="submitting">កំពុងផ្ញើ... &bull; Submitting...</span>
                <span v-else-if="activeGuest.rsvp">កែប្រែការបញ្ជាក់ &bull; Update RSVP</span>
                <span v-else>ផ្ញើការបញ្ជាក់ &bull; Confirm RSVP</span>
              </button>
            </form>
          </div>

          <!-- No Personalized Guest Token Notice -->
          <div
            v-else
            class="rounded-2xl border px-4 py-4 text-center"
            :style="{
              backgroundColor: theme.background,
              borderColor: `${theme.primary}25`
            }"
          >
            <p class="text-xs font-semibold kh-text" :style="{ color: theme.accent }">
              ការបញ្ជាក់ការចូលរួម (RSVP) អាចប្រើបានតាមតំណភ្ជាប់ផ្ទាល់ខ្លួនរបស់ភ្ញៀវ
            </p>
            <p class="mt-1 text-[11px] opacity-70">
              RSVP is enabled when you open this invitation via your personalized guest link.
            </p>
          </div>

          <!-- Guest Wishes Wall -->
          <div
            class="pt-5 border-t space-y-3"
            :style="{ borderColor: `${theme.primary}22` }"
          >
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-bold kh-text" :style="{ color: theme.accent }">
                ពាក្យជូនពរពីភ្ញៀវកិត្តិយស &bull; Guest Wishes
              </h3>
              <span
                class="rounded-full px-2.5 py-0.5 text-[11px] font-bold"
                :style="{ backgroundColor: `${theme.primary}18`, color: theme.primary }"
              >
                {{ sortedWishes.length }}
              </span>
            </div>

            <div v-if="sortedWishes.length" class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
              <div
                v-for="wish in sortedWishes"
                :key="wish.id"
                class="rounded-2xl border p-3.5 text-left"
                :style="{
                  backgroundColor: theme.background,
                  borderColor: `${theme.primary}20`
                }"
              >
                <div class="flex items-center justify-between gap-2 mb-1.5">
                  <span class="text-xs font-bold kh-text truncate" :style="{ color: theme.accent }">
                    {{ wish.name }}
                  </span>
                  <span
                    class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold kh-text"
                    :style="wish.attendance === 'attending'
                      ? { backgroundColor: `${theme.primary}20`, color: theme.primary }
                      : { backgroundColor: `${theme.text}14`, color: theme.text }"
                  >
                    {{ wish.attendance === 'attending' ? 'ចូលរួម • Attending' : 'ជូនពរ • Wishes' }}
                  </span>
                </div>
                <p class="text-xs sm:text-sm leading-relaxed opacity-90 kh-text whitespace-pre-line">
                  {{ wish.wishMessage }}
                </p>
                <p v-if="wish.respondedAt" class="mt-1.5 text-[10px] opacity-55">
                  {{ formatTimestamp(wish.respondedAt) }}
                </p>
              </div>
            </div>

            <div
              v-else
              class="rounded-2xl px-4 py-5 text-center text-xs opacity-65 kh-text"
              :style="{ backgroundColor: theme.background }"
            >
              មិនទាន់មានពាក្យជូនពរនៅឡើយទេ &bull; No congratulatory wishes yet.
            </div>
          </div>
        </div>
      </template>
    </InvitationCardRenderer>
  </div>
</template>

<script setup lang="ts">
import type { Guest, InvitationEvent, InvitationTemplate } from '~/types/invitation'

definePageMeta({
  layout: 'blank'
})

interface PublicWish {
  id: string
  name: string
  attendance: 'attending' | 'declined'
  wishMessage: string
  respondedAt: string
}

interface PublicInviteResponse {
  event: InvitationEvent
  template: InvitationTemplate
  guest: Guest | null
  wishes: PublicWish[]
}

const route = useRoute()

const slug = computed(() => String(route.params.slug || ''))
const guestToken = computed(() => (route.query.g ? String(route.query.g) : undefined))
const previewQuery = computed(() => (route.query.preview ? String(route.query.preview) : undefined))
const isPreview = computed(() => previewQuery.value === '1')

const { data, pending, error } = await useFetch<PublicInviteResponse>(
  () => `/api/invite/${encodeURIComponent(slug.value)}`,
  {
    query: computed(() => ({
      ...(guestToken.value ? { g: guestToken.value } : {}),
      ...(previewQuery.value ? { preview: previewQuery.value } : {})
    })),
    key: `invite-${slug.value}-${guestToken.value || 'public'}-${previewQuery.value || '0'}`
  }
)

const activeGuest = ref<Guest | null>(data.value?.guest ?? null)
const wishesList = ref<PublicWish[]>(data.value?.wishes ? [...data.value.wishes] : [])

watch(data, (val) => {
  activeGuest.value = val?.guest ?? null
  wishesList.value = val?.wishes ? [...val.wishes] : []
})

const guestDisplayName = computed(() => {
  const g = activeGuest.value ?? data.value?.guest
  if (!g) return 'ភ្ញៀវកិត្តិយស • Honored Guest'
  return `${g.prefix || ''} ${g.fullName || ''}`.trim() || 'ភ្ញៀវកិត្តិយស • Honored Guest'
})

function formatSafeDateLabel(iso?: string): string {
  if (!iso) return ''
  const parts = iso.split('T')[0]?.split('-')
  if (!parts || parts.length !== 3) return iso
  const months = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER']
  const m = Number(parts[1]) - 1
  const d = Number(parts[2])
  if (m < 0 || m > 11 || Number.isNaN(d)) return iso
  return `${d} ${months[m]} ${parts[0]}`
}

const customTemplateSrc = computed(() => {
  const url = data.value?.template?.uiConfig?.customHtmlUrl
  if (!url) return ''
  const ev = data.value?.event
  const q = new URLSearchParams()
  q.set('guest', guestDisplayName.value)
  if (ev?.slug) q.set('slug', ev.slug)
  if (guestToken.value) q.set('token', guestToken.value)
  if (ev?.hostLine) q.set('host', ev.hostLine)
  if (ev?.weddingDetails?.groomName) q.set('groom', ev.weddingDetails.groomName)
  if (ev?.weddingDetails?.brideName) q.set('bride', ev.weddingDetails.brideName)
  if (ev?.venueName) q.set('venue', ev.venueName)
  if (ev?.venueAddress) q.set('address', ev.venueAddress)
  if (ev?.mapUrl) q.set('mapUrl', ev.mapUrl)
  if (ev?.greetingText) q.set('greeting', ev.greetingText)
  if (ev?.eventDate) q.set('isoDate', ev.eventDate)
  const dateLabel = ev?.weddingDetails?.ceremonyDateKh || formatSafeDateLabel(ev?.eventDate)
  if (dateLabel) q.set('date', dateLabel)
  if (ev?.weddingDetails?.groomFather) q.set('gf', ev.weddingDetails.groomFather)
  if (ev?.weddingDetails?.groomMother) q.set('gm', ev.weddingDetails.groomMother)
  if (ev?.weddingDetails?.brideFather) q.set('bf', ev.weddingDetails.brideFather)
  if (ev?.weddingDetails?.brideMother) q.set('bm', ev.weddingDetails.brideMother)
  if (Array.isArray(ev?.galleryImages) && ev.galleryImages.length) {
    q.set('gallery', ev.galleryImages.join(','))
  }
  if (Array.isArray(ev?.weddingDetails?.photoMoments) && ev.weddingDetails.photoMoments.length) {
    q.set('moments', JSON.stringify(ev.weddingDetails.photoMoments.map(m => ({ t: m.title || '', c: m.caption || '' }))))
  }
  return `${url}?${q.toString()}`
})

const theme = computed(() => {
  return data.value?.template?.uiConfig?.colors ?? {
    background: '#FDFBF7',
    surface: '#FFFFFF',
    primary: '#B4833E',
    accent: '#5C3D18',
    text: '#2D241C'
  }
})

const maxPax = computed(() => Math.max(1, Number(activeGuest.value?.maxPax || 1)))

// Dynamic SSR Open Graph & SEO meta tags for Telegram / Facebook rich link previews
const seoTitle = computed(() => {
  const ev = data.value?.event
  if (!ev) return 'Invitation Not Found — DG Invitation'
  if (activeGuest.value) {
    return `${ev.title} — ជូនចំពោះ ${guestDisplayName.value}`
  }
  return `${ev.title} — ${ev.hostLine}`
})

const seoDescription = computed(() => {
  const ev = data.value?.event
  if (!ev) return 'Digital invitation powered by DG Invitation.'
  const venuePart = ev.venueName ? ` • ${ev.venueName}` : ''
  if (activeGuest.value) {
    return `សូមគោរពអញ្ជើញ ${guestDisplayName.value} ចូលរួមក្នុង ${ev.title}${venuePart}`
  }
  return `${ev.greetingText || ev.hostLine}${venuePart}`
})

useSeoMeta({
  title: seoTitle,
  description: seoDescription,
  ogTitle: seoTitle,
  ogDescription: seoDescription,
  ogType: 'website',
  twitterCard: 'summary_large_image'
})

// RSVP Form State
const form = reactive<{
  attendance: 'attending' | 'declined'
  guestsCount: number
  wishMessage: string
}>({
  attendance: activeGuest.value?.rsvp?.attendance ?? 'attending',
  guestsCount: Math.min(maxPax.value, Math.max(1, activeGuest.value?.rsvp?.guestsCount ?? 1)),
  wishMessage: activeGuest.value?.rsvp?.wishMessage ?? ''
})

watch(activeGuest, (guest) => {
  if (!guest) return
  form.attendance = guest.rsvp?.attendance ?? 'attending'
  form.guestsCount = Math.min(Math.max(1, guest.maxPax || 1), Math.max(1, guest.rsvp?.guestsCount ?? 1))
  form.wishMessage = guest.rsvp?.wishMessage ?? ''
})

const submitting = ref(false)
const submitError = ref('')
const submitSuccess = ref('')

async function submitRsvp() {
  if (!activeGuest.value) return

  submitting.value = true
  submitError.value = ''
  submitSuccess.value = ''

  try {
    const res = await $fetch<{ guest: Guest }>(`/api/invite/${encodeURIComponent(slug.value)}/rsvp`, {
      method: 'POST',
      body: {
        token: activeGuest.value.inviteToken,
        attendance: form.attendance,
        guestsCount: form.attendance === 'attending' ? Math.min(maxPax.value, Math.max(1, form.guestsCount)) : 1,
        wishMessage: form.wishMessage.trim()
      }
    })

    activeGuest.value = res.guest

    // Update Guest Wishes Wall live
    const updatedRsvp = res.guest.rsvp
    const guestName = `${res.guest.prefix || ''} ${res.guest.fullName || ''}`.trim()
    const existingIdx = wishesList.value.findIndex(w => w.id === res.guest.id)

    if (updatedRsvp?.wishMessage) {
      const updatedWish: PublicWish = {
        id: res.guest.id,
        name: guestName,
        attendance: updatedRsvp.attendance,
        wishMessage: updatedRsvp.wishMessage,
        respondedAt: updatedRsvp.respondedAt
      }
      if (existingIdx !== -1) {
        wishesList.value.splice(existingIdx, 1, updatedWish)
      } else {
        wishesList.value.unshift(updatedWish)
      }
    } else if (existingIdx !== -1) {
      wishesList.value.splice(existingIdx, 1)
    }

    submitSuccess.value = 'សូមអរគុណ! ការបញ្ជាក់របស់អ្នកត្រូវបានរក្សាទុក។ • Thank you! Your RSVP has been saved.'
  } catch (err: any) {
    submitError.value = err?.data?.statusMessage || err?.statusMessage || 'Unable to submit RSVP. Please try again.'
  } finally {
    submitting.value = false
  }
}

const sortedWishes = computed(() => {
  return [...wishesList.value].sort((a, b) => {
    const tA = new Date(a.respondedAt).getTime() || 0
    const tB = new Date(b.respondedAt).getTime() || 0
    return tB - tA
  })
})

function formatTimestamp(iso: string) {
  const d = new Date(iso)
  if (Number.isNaN(d.getTime())) return iso
  return d.toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  })
}
</script>
