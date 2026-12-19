<template>
  <div
    class="w-full overflow-hidden transition-all duration-300"
    :class="compact ? 'rounded-[28px] border-[6px] border-slate-900 shadow-xl' : 'min-h-screen'"
    :style="{
      backgroundColor: config.colors.background,
      color: config.colors.text,
      fontFamily: `'${config.fonts.body}', 'Noto Sans Khmer', sans-serif`
    }"
  >
    <!-- 3D Animated Double-Door Reveal Cover (for 3D Door Reveal Templates) -->
    <div
      v-if="config.sections.envelopeIntro && !opened && config.coverEffect === '3d-door'"
      class="relative flex items-center justify-center overflow-hidden select-none"
      :class="compact ? 'min-h-[560px]' : 'min-h-screen'"
      :style="{ backgroundColor: config.colors.background }"
    >
      <!-- Revealed Couple Hero Photo & Welcome Behind the 3D Doors -->
      <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
        <img
          v-if="effectiveHeroImage"
          :src="effectiveHeroImage"
          :alt="`${hostLine} cover`"
          class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000"
          :class="doorOpening ? 'scale-105' : 'scale-115 blur-[2px]'"
        />
        <div
          class="absolute inset-0 transition-opacity duration-1000"
          :style="{ background: `linear-gradient(180deg, ${config.colors.background}70 0%, ${config.colors.background}CC 100%)` }"
        />
        <!-- Golden Light Burst when Doors Open -->
        <div
          class="absolute inset-0 pointer-events-none transition-opacity duration-700"
          :class="doorOpening ? 'opacity-100' : 'opacity-0'"
          style="background: radial-gradient(circle at 50% 45%, rgba(251,191,36,0.45) 0%, transparent 65%);"
        />
        <div class="relative z-10 text-white space-y-2 transition-all duration-700" :class="doorOpening ? 'opacity-100 translate-y-0' : 'opacity-60 translate-y-2'">
          <div class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-amber-200 kh-text">
            {{ config.coverBadgeText }}
          </div>
          <h1
            class="font-bold leading-snug drop-shadow-lg"
            :class="compact ? 'text-2xl' : 'text-4xl'"
            :style="{ fontFamily: `'${config.fonts.heading}', 'Noto Serif Khmer', serif` }"
          >
            {{ hostLine }}
          </h1>
          <p class="text-xs sm:text-sm text-amber-100/90 kh-text">{{ guestDisplayName }}</p>
        </div>
      </div>

      <!-- 3D Perspective Double-Door Stage -->
      <div
        class="door-3d-stage relative z-20 w-full h-full flex cursor-pointer"
        :class="compact ? 'min-h-[560px]' : 'min-h-screen'"
        @click="trigger3dDoorOpen"
      >
        <!-- Left 3D Palace Door -->
        <div
          class="door-panel door-panel-left w-1/2 h-full relative flex items-center justify-end pr-3 border-r-2 shadow-2xl"
          :class="{ 'door-open-left': doorOpening }"
          :style="{
            background: `linear-gradient(135deg, ${config.colors.background} 0%, ${config.colors.accent} 100%)`,
            borderColor: config.colors.primary
          }"
        >
          <div
            class="absolute inset-3 sm:inset-5 rounded-l-2xl border-2 pointer-events-none opacity-75"
            :style="{ borderColor: config.colors.primary }"
          />
          <div
            class="absolute inset-6 sm:inset-9 rounded-l-xl border pointer-events-none opacity-45"
            :style="{ borderColor: config.colors.primary }"
          />
          <!-- Left Golden Door Handle -->
          <div
            class="w-3 h-14 rounded-full shadow-lg border"
            :style="{ backgroundColor: config.colors.primary, borderColor: '#FFF7D6' }"
          />
        </div>

        <!-- Right 3D Palace Door -->
        <div
          class="door-panel door-panel-right w-1/2 h-full relative flex items-center justify-start pl-3 border-l-2 shadow-2xl"
          :class="{ 'door-open-right': doorOpening }"
          :style="{
            background: `linear-gradient(225deg, ${config.colors.background} 0%, ${config.colors.accent} 100%)`,
            borderColor: config.colors.primary
          }"
        >
          <div
            class="absolute inset-3 sm:inset-5 rounded-r-2xl border-2 pointer-events-none opacity-75"
            :style="{ borderColor: config.colors.primary }"
          />
          <div
            class="absolute inset-6 sm:inset-9 rounded-r-xl border pointer-events-none opacity-45"
            :style="{ borderColor: config.colors.primary }"
          />
          <!-- Right Golden Door Handle -->
          <div
            class="w-3 h-14 rounded-full shadow-lg border"
            :style="{ backgroundColor: config.colors.primary, borderColor: '#FFF7D6' }"
          />
        </div>

        <!-- Center Floating Royal Door Crest & Open CTA -->
        <div
          class="absolute inset-0 z-30 flex flex-col items-center justify-center text-center px-6 transition-all duration-500"
          :class="doorOpening ? 'opacity-0 scale-110 pointer-events-none' : 'opacity-100 scale-100'"
        >
          <div
            class="w-28 h-28 sm:w-32 sm:h-32 rounded-full flex flex-col items-center justify-center shadow-2xl border-4 mb-5 animate-pulse-slow"
            :style="{
              backgroundColor: config.colors.surface,
              borderColor: config.colors.primary,
              color: config.colors.accent
            }"
          >
            <span class="text-xs font-extrabold uppercase tracking-widest opacity-70">3D DOOR</span>
            <span class="text-2xl font-extrabold my-0.5" :style="{ color: config.colors.primary }">&#10022;</span>
            <span class="text-[11px] font-extrabold kh-text px-2 leading-tight">បើកទ្វារ</span>
          </div>

          <div
            class="rounded-2xl px-5 py-3.5 mb-5 border backdrop-blur-md shadow-xl max-w-xs w-full"
            :style="{
              backgroundColor: `${config.colors.background}D8`,
              borderColor: `${config.colors.primary}80`,
              color: '#FFFFFF'
            }"
          >
            <div class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-200 mb-1 kh-text">
              សូមគោរពអញ្ជើញ &bull; CORDIALLY INVITING
            </div>
            <div class="text-base sm:text-lg font-extrabold kh-text text-white">
              {{ guestDisplayName }}
            </div>
          </div>

          <button
            type="button"
            class="px-7 py-3 rounded-full font-extrabold text-sm text-white shadow-2xl border border-amber-200/70 transition hover:scale-105 active:scale-95 kh-text"
            :style="{ backgroundColor: config.colors.primary }"
            @click.stop="trigger3dDoorOpen"
          >
            {{ config.ctaButtonText || 'បើកទ្វារធៀបអញ្ជើញ • Open the Door' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Standard Envelope / Cover View -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened"
      class="flex flex-col items-center justify-center text-center px-6 py-12"
      :class="compact ? 'min-h-[540px]' : 'min-h-screen max-w-lg mx-auto'"
    >
      <div
        class="w-full rounded-3xl p-7 sm:p-9 shadow-lg relative overflow-hidden"
        :class="ornamentCardClass"
        :style="{
          backgroundColor: config.colors.surface,
          borderColor: `${config.colors.primary}55`
        }"
      >
        <!-- Distinct Ornament Motif -->
        <div class="flex items-center justify-center gap-2 mb-4" :style="{ color: config.colors.primary }">
          <template v-if="config.ornamentStyle === 'khmer-gold'">
            <span class="h-[2px] w-10 rounded-full" :style="{ backgroundColor: config.colors.primary }" />
            <span class="text-base">&#10022; &#9830; &#10022;</span>
            <span class="h-[2px] w-10 rounded-full" :style="{ backgroundColor: config.colors.primary }" />
          </template>
          <template v-else-if="config.ornamentStyle === 'floral-blush'">
            <span class="h-[1px] w-8 opacity-60" :style="{ backgroundColor: config.colors.primary }" />
            <span class="text-base">&#10047; &#10048; &#10047;</span>
            <span class="h-[1px] w-8 opacity-60" :style="{ backgroundColor: config.colors.primary }" />
          </template>
          <template v-else>
            <span class="h-1 w-16 rounded-full" :style="{ backgroundColor: config.colors.primary }" />
          </template>
        </div>

        <p
          class="text-xs font-bold tracking-[0.16em] uppercase mb-3 kh-text"
          :style="{ color: config.colors.primary }"
        >
          {{ config.coverBadgeText }}
        </p>

        <h1
          class="font-bold leading-snug mb-2"
          :class="compact ? 'text-2xl' : 'text-3xl sm:text-4xl'"
          :style="{
            color: config.colors.accent,
            fontFamily: `'${config.fonts.heading}', 'Noto Serif Khmer', serif`
          }"
        >
          {{ hostLine }}
        </h1>

        <p class="text-sm opacity-75 mb-5 kh-text">{{ eventTitle }}</p>

        <!-- User-Uploaded or Curated Template Hero Cover Photo -->
        <div
          v-if="effectiveHeroImage"
          class="mb-5 rounded-2xl overflow-hidden border shadow-sm"
          :style="{ borderColor: `${config.colors.primary}35` }"
        >
          <img
            :src="effectiveHeroImage"
            :alt="`${hostLine} cover photo`"
            class="w-full h-52 sm:h-60 object-cover"
          />
        </div>

        <!-- Personalized Guest Box -->
        <div
          class="rounded-2xl px-5 py-4 mb-6 border"
          :style="{
            backgroundColor: config.colors.background,
            borderColor: `${config.colors.primary}35`
          }"
        >
          <div class="text-xs uppercase tracking-wider opacity-70 mb-1 kh-text">
            សូមគោរពអញ្ជើញ &bull; Cordially Inviting
          </div>
          <div class="text-lg sm:text-xl font-bold kh-text" :style="{ color: config.colors.accent }">
            {{ guestDisplayName }}
          </div>
        </div>

        <button
          type="button"
          class="w-full py-3.5 px-6 rounded-full font-bold text-white shadow-md transition hover:opacity-95 active:scale-[0.99] kh-text"
          :style="{ backgroundColor: config.colors.primary }"
          @click="opened = true"
        >
          {{ config.ctaButtonText || 'Open Invitation' }}
        </button>
      </div>
    </div>

    <!-- Full Opened Invitation Content -->
    <div v-else class="max-w-xl mx-auto px-5 py-8 space-y-6">
      <!-- Top Hero Card -->
      <div
        class="rounded-3xl p-7 text-center shadow-sm"
        :class="ornamentCardClass"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}40` }"
      >
        <div class="text-xs font-bold tracking-[0.14em] uppercase mb-2 kh-text" :style="{ color: config.colors.primary }">
          {{ config.coverBadgeText }}
        </div>
        <h1
          class="text-3xl font-bold mb-2"
          :style="{
            color: config.colors.accent,
            fontFamily: `'${config.fonts.heading}', 'Noto Serif Khmer', serif`
          }"
        >
          {{ hostLine }}
        </h1>
        <p class="text-sm font-semibold opacity-80 kh-text mb-4">{{ eventTitle }}</p>

        <!-- User-Uploaded or Curated Template Hero Cover Photo -->
        <div
          v-if="effectiveHeroImage"
          class="mb-5 rounded-2xl overflow-hidden border shadow-sm"
          :style="{ borderColor: `${config.colors.primary}35` }"
        >
          <img
            :src="effectiveHeroImage"
            :alt="`${hostLine} hero photo`"
            class="w-full h-56 sm:h-64 object-cover"
          />
        </div>

        <!-- Parents of Groom & Bride Block (មាតាបិតាទាំងសងខាង) -->
        <div
          v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
          class="grid grid-cols-2 gap-3 text-xs rounded-2xl p-4 mb-5 border text-center"
          :style="{ backgroundColor: config.colors.background, borderColor: `${config.colors.primary}25` }"
        >
          <div class="space-y-1">
            <div class="font-extrabold uppercase tracking-wide opacity-75 kh-text" :style="{ color: config.colors.primary }">
              មាតាបិតាកូនកម្លោះ
            </div>
            <div v-if="weddingDetails.groomFather" class="font-bold kh-text">{{ weddingDetails.groomFather }}</div>
            <div v-if="weddingDetails.groomMother" class="font-bold kh-text">{{ weddingDetails.groomMother }}</div>
          </div>
          <div class="space-y-1">
            <div class="font-extrabold uppercase tracking-wide opacity-75 kh-text" :style="{ color: config.colors.primary }">
              មាតាបិតាកូនក្រមុំ
            </div>
            <div v-if="weddingDetails.brideFather" class="font-bold kh-text">{{ weddingDetails.brideFather }}</div>
            <div v-if="weddingDetails.brideMother" class="font-bold kh-text">{{ weddingDetails.brideMother }}</div>
          </div>
        </div>

        <div
          class="inline-block rounded-xl px-4 py-2 text-sm font-bold kh-text mb-4"
          :style="{ backgroundColor: `${config.colors.primary}15`, color: config.colors.accent }"
        >
          ភ្ញៀវកិត្តិយស៖ {{ guestDisplayName }}
        </div>

        <p class="text-sm leading-relaxed opacity-85 kh-text">
          {{ greetingText }}
        </p>

        <!-- Live Countdown + Event Date -->
        <div v-if="config.sections.countdown" class="mt-5 pt-5 border-t" :style="{ borderColor: `${config.colors.primary}20` }">
          <div class="text-xs uppercase tracking-wider opacity-65 mb-1">Event Date &amp; Time</div>
          <div v-if="weddingDetails?.ceremonyDateKh" class="text-sm font-bold mb-1 kh-text" :style="{ color: config.colors.accent }">
            {{ weddingDetails.ceremonyDateKh }}
          </div>
          <div class="text-sm font-bold mb-3" :style="{ color: config.colors.primary }">
            {{ formattedDate }}
          </div>
          <ClientOnly>
            <div v-if="countdown.active" class="grid grid-cols-4 gap-2 max-w-xs mx-auto">
              <div class="rounded-xl py-2 px-1" :style="{ backgroundColor: config.colors.background }">
                <div class="text-lg font-extrabold" :style="{ color: config.colors.accent }">{{ countdown.days }}</div>
                <div class="text-[10px] uppercase opacity-65 font-semibold">Days</div>
              </div>
              <div class="rounded-xl py-2 px-1" :style="{ backgroundColor: config.colors.background }">
                <div class="text-lg font-extrabold" :style="{ color: config.colors.accent }">{{ countdown.hours }}</div>
                <div class="text-[10px] uppercase opacity-65 font-semibold">Hours</div>
              </div>
              <div class="rounded-xl py-2 px-1" :style="{ backgroundColor: config.colors.background }">
                <div class="text-lg font-extrabold" :style="{ color: config.colors.accent }">{{ countdown.minutes }}</div>
                <div class="text-[10px] uppercase opacity-65 font-semibold">Min</div>
              </div>
              <div class="rounded-xl py-2 px-1" :style="{ backgroundColor: config.colors.background }">
                <div class="text-lg font-extrabold" :style="{ color: config.colors.accent }">{{ countdown.seconds }}</div>
                <div class="text-[10px] uppercase opacity-65 font-semibold">Sec</div>
              </div>
            </div>
          </ClientOnly>
        </div>
      </div>

      <!-- Schedule Section -->
      <div
        v-if="config.sections.schedule && schedule.length"
        class="rounded-3xl p-6 shadow-sm border"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}25` }"
      >
        <h2 class="text-lg font-bold mb-4 kh-text" :style="{ color: config.colors.accent }">
          កម្មវិធីសិរីមង្គល &bull; Schedule
        </h2>
        <div class="space-y-3">
          <div
            v-for="(item, idx) in schedule"
            :key="idx"
            class="flex items-start gap-3 p-3 rounded-xl"
            :style="{ backgroundColor: config.colors.background }"
          >
            <span
              class="text-xs font-bold px-2.5 py-1 rounded-lg text-white shrink-0"
              :style="{ backgroundColor: config.colors.primary }"
            >
              {{ item.time }}
            </span>
            <span class="text-sm font-medium kh-text">{{ item.title }}</span>
          </div>
        </div>
      </div>

      <!-- Venue & Google Map Section -->
      <div
        v-if="config.sections.googleMap"
        class="rounded-3xl p-6 shadow-sm border text-center"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}25` }"
      >
        <h2 class="text-lg font-bold mb-1 kh-text" :style="{ color: config.colors.accent }">
          ទីតាំងកម្មវិធី &bull; Venue
        </h2>
        <p class="font-semibold text-sm mb-1">{{ venueName }}</p>
        <p class="text-xs opacity-75 mb-4">{{ venueAddress }}</p>
        <a
          v-if="mapUrl"
          :href="mapUrl"
          target="_blank"
          rel="noopener"
          class="inline-flex items-center justify-center px-5 py-2.5 rounded-full text-sm font-bold text-white"
          :style="{ backgroundColor: config.colors.primary }"
        >
          Open in Google Maps &rarr;
        </a>
      </div>

      <!-- Photo Gallery Section -->
      <div
        v-if="galleryImages && galleryImages.length"
        class="rounded-3xl p-6 shadow-sm border"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}25` }"
      >
        <h2 class="text-lg font-bold mb-4 text-center kh-text" :style="{ color: config.colors.accent }">
          កម្រងរូបភាពអនុស្សាវរីយ៍ &bull; Gallery
        </h2>
        <div class="grid grid-cols-2 gap-3">
          <img
            v-for="(img, i) in galleryImages"
            :key="i"
            :src="img"
            alt="Event memory"
            loading="lazy"
            class="w-full h-40 object-cover rounded-2xl border"
            :style="{ borderColor: `${config.colors.primary}20` }"
          />
        </div>
      </div>

      <!-- Background Music Floating Toggle -->
      <div v-if="bgMusicUrl" class="fixed bottom-5 right-5 z-50">
        <audio ref="audioRef" :src="bgMusicUrl" loop />
        <button
          type="button"
          class="px-4 py-2.5 rounded-full shadow-lg text-xs font-bold text-white flex items-center gap-2"
          :style="{ backgroundColor: config.colors.primary }"
          @click="toggleMusic"
        >
          <span>{{ musicPlaying ? '&#10074;&#10074; Pause Music' : '&#9835; Play Music' }}</span>
        </button>
      </div>

      <!-- KHQR Digital Gift Envelope Section (ចងដៃ) -->
      <div
        v-if="config.sections.khqrGift && (compact || khqrGift?.enabled)"
        class="rounded-3xl p-6 shadow-sm border text-center"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}25` }"
      >
        <div class="text-xs font-bold uppercase tracking-widest mb-1" :style="{ color: config.colors.primary }">
          KHQR DIGITAL GIFT
        </div>
        <h2 class="text-lg font-bold mb-1 kh-text" :style="{ color: config.colors.accent }">
          ចងដៃឌីជីថល &bull; Send Blessing Gift
        </h2>
        <p class="text-xs opacity-75 mb-4 kh-text">
          {{ khqrGift?.note || 'សម្រាប់ភ្ញៀវកិត្តិយសដែលមិនអាចអញ្ជើញចូលរួមផ្ទាល់ អាចផ្ញើពាក្យជូនពរ និងចងដៃតាមរយៈ KHQR។' }}
        </p>

        <div
          class="rounded-2xl p-4 inline-block border max-w-[240px] w-full"
          :style="{ backgroundColor: config.colors.background, borderColor: `${config.colors.primary}30` }"
        >
          <img
            v-if="khqrGift?.qrImageUrl"
            :src="khqrGift.qrImageUrl"
            alt="KHQR Code"
            class="w-40 h-40 object-contain mx-auto rounded-xl bg-white p-2 mb-2"
          />
          <div
            v-else
            class="w-36 h-36 mx-auto rounded-xl bg-white border border-dashed flex flex-col items-center justify-center text-xs font-bold mb-2"
            :style="{ borderColor: config.colors.primary, color: config.colors.primary }"
          >
            <span>KHQR</span>
            <span class="text-[10px] opacity-70 mt-1">ABA / ACLEDA</span>
          </div>
          <div class="text-xs font-extrabold">{{ khqrGift?.bankName || 'ABA Bank (KHQR)' }}</div>
          <div class="text-xs font-semibold opacity-80">{{ khqrGift?.accountName || hostLine }}</div>
          <div v-if="khqrGift?.accountNumber" class="text-[11px] font-mono opacity-75 mt-0.5">
            {{ khqrGift.accountNumber }}
          </div>
        </div>
      </div>

      <!-- RSVP Slot -->
      <div
        v-if="config.sections.rsvp"
        class="rounded-3xl p-6 shadow-sm border"
        :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}25` }"
      >
        <slot name="rsvp">
          <h2 class="text-lg font-bold mb-2 kh-text" :style="{ color: config.colors.accent }">
            បញ្ជាក់ការចូលរួម &bull; RSVP
          </h2>
          <p class="text-xs opacity-75">Guests can confirm attendance and leave congratulatory wishes here.</p>
        </slot>
      </div>

      <div v-if="compact || config.coverEffect === '3d-door'" class="text-center pb-2">
        <button
          type="button"
          class="text-xs font-semibold underline opacity-75"
          @click="resetCover"
        >
          {{ config.coverEffect === '3d-door' ? 'Replay 3D Door Animation' : 'Reset Envelope Cover' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TemplateUiConfig, EventScheduleItem, KhqrGiftInfo, WeddingDetails } from '~/types/invitation'

const props = withDefaults(defineProps<{
  config: TemplateUiConfig
  eventTitle?: string
  hostLine?: string
  weddingDetails?: WeddingDetails | null
  guestDisplayName?: string
  eventDate?: string
  venueName?: string
  venueAddress?: string
  mapUrl?: string
  greetingText?: string
  schedule?: EventScheduleItem[]
  khqrGift?: KhqrGiftInfo | null
  galleryImages?: string[]
  bgMusicUrl?: string
  compact?: boolean
}>(), {
  eventTitle: 'ពិធីមង្គលការ សុខា & ដារ៉ា',
  hostLine: 'Sokha & Dara',
  weddingDetails: null,
  guestDisplayName: 'លោក សុខ ដារ៉ា',
  eventDate: '2026-12-27T17:00',
  venueName: 'Grand Ballroom, Koh Pich',
  venueAddress: 'Diamond Island, Phnom Penh',
  mapUrl: 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh',
  greetingText: 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី ចូលរួមជាភ្ញៀវកិត្តិយសក្នុងកម្មវិធីដ៏សប្បាយរីករាយនេះ។',
  schedule: () => [
    { time: '07:00 AM', title: 'ពិធីហែជំនូន • Groom Procession' },
    { time: '05:00 PM', title: 'ពិសាភោជនាហារ • Reception Dinner' }
  ],
  khqrGift: null,
  galleryImages: () => [],
  bgMusicUrl: '',
  compact: false
})

const audioRef = ref<HTMLAudioElement | null>(null)
const musicPlaying = ref(false)

function toggleMusic() {
  if (!audioRef.value) return
  if (musicPlaying.value) {
    audioRef.value.pause()
    musicPlaying.value = false
  } else {
    void audioRef.value.play()
    musicPlaying.value = true
  }
}

const opened = ref(!props.config.sections.envelopeIntro)
const doorOpening = ref(false)

const effectiveHeroImage = computed(() => {
  if (props.galleryImages && props.galleryImages.length) return props.galleryImages[0]
  return props.config.thumbnailUrl || ''
})

function trigger3dDoorOpen() {
  if (doorOpening.value) return
  doorOpening.value = true
  setTimeout(() => {
    opened.value = true
  }, 1150)
}

function resetCover() {
  doorOpening.value = false
  opened.value = false
}

watch(() => props.config.sections.envelopeIntro, (val) => {
  doorOpening.value = false
  opened.value = !val
})

const ornamentCardClass = computed(() => {
  if (props.config.ornamentStyle === 'khmer-gold') return 'border-2 ring-4 ring-amber-500/10'
  if (props.config.ornamentStyle === 'floral-blush') return 'border-2 ring-4 ring-pink-400/10'
  return 'border'
})

const formattedDate = computed(() => {
  if (!props.eventDate) return ''
  // Parse YYYY-MM-DDTHH:mm deterministically to avoid SSR/client timezone hydration mismatches
  const match = props.eventDate.match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})/)
  if (match) {
    const [, y, m, d, hh, mm] = match
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
    const hNum = Number(hh)
    const ampm = hNum >= 12 ? 'PM' : 'AM'
    const h12 = hNum % 12 === 0 ? 12 : hNum % 12
    return `${d} ${months[Number(m) - 1] || m} ${y} • ${h12}:${mm} ${ampm}`
  }
  return props.eventDate
})

const nowTs = ref(Date.now())
let timer: ReturnType<typeof setInterval> | null = null

onMounted(() => {
  nowTs.value = Date.now()
  timer = setInterval(() => {
    nowTs.value = Date.now()
  }, 1000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})

const countdown = computed(() => {
  const target = new Date(props.eventDate).getTime()
  if (Number.isNaN(target) || target <= nowTs.value) {
    return { active: false, days: '00', hours: '00', minutes: '00', seconds: '00' }
  }
  const diff = Math.floor((target - nowTs.value) / 1000)
  const days = Math.floor(diff / 86400)
  const hours = Math.floor((diff % 86400) / 3600)
  const minutes = Math.floor((diff % 3600) / 60)
  const seconds = diff % 60
  return {
    active: true,
    days: String(days).padStart(2, '0'),
    hours: String(hours).padStart(2, '0'),
    minutes: String(minutes).padStart(2, '0'),
    seconds: String(seconds).padStart(2, '0')
  }
})
</script>


<style scoped>
.door-3d-stage {
  perspective: 1400px;
  transform-style: preserve-3d;
}

.door-panel {
  transition: transform 1.15s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
  backface-visibility: hidden;
  will-change: transform;
}

.door-panel-left {
  transform-origin: left center;
}

.door-panel-right {
  transform-origin: right center;
}

.door-open-left {
  transform: rotateY(-115deg);
}

.door-open-right {
  transform: rotateY(115deg);
}

.animate-pulse-slow {
  animation: pulseSlow 2.6s ease-in-out infinite;
}

@keyframes pulseSlow {
  0%, 100% {
    transform: scale(1);
    box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.45);
  }
  50% {
    transform: scale(1.04);
    box-shadow: 0 0 0 14px rgba(212, 175, 55, 0);
  }
}
</style>
