<template>
  <div
    class="w-full overflow-hidden transition-all duration-500"
    :class="compact ? 'rounded-[28px] border-[6px] border-slate-900 shadow-2xl' : 'min-h-screen bg-[#f0f9f8]'"
  >
    <div
      class="mx-auto bg-white min-h-full relative overflow-hidden shadow-xl text-[#111111]"
      :class="opened ? 'max-w-lg' : 'max-w-[400px] sm:max-w-[420px]'"
    >
      <!-- ==================== FRONT COVER (Authentic Classic Turquoise Card Artwork + Live Dynamic Overlays) ==================== -->
      <div
        v-if="config.sections.envelopeIntro && !opened"
        class="relative w-full bg-[#f6feff] flex flex-col items-center"
      >
        <!-- Personalized Guest Banner at Top -->
        <div
          class="w-full px-4 py-3 text-center border-b"
          :style="{ backgroundColor: `${teal}18`, borderColor: `${teal}45` }"
        >
          <div class="text-[10px] font-bold uppercase tracking-[0.14em] leading-tight" :style="{ color: tealDark }">
            សូមគោរពអញ្ជើញ &bull; CORDIALLY INVITING
          </div>
          <div class="text-sm sm:text-[15px] font-moul text-slate-900 mt-1.5 leading-relaxed">
            {{ guestDisplayName }}
          </div>
        </div>

        <!-- Exact Proportional Card Artwork with Pixel-Aligned Dynamic Text -->
        <div class="relative w-full aspect-[986/1972] select-none overflow-hidden">
          <img
            :src="heroPhoto ? '/templates/turquoise-lovebird-card/cover-right-photo-slot.jpg' : '/templates/turquoise-lovebird-card/cover-right-clean.jpg'"
            alt="Turquoise Lovebird Classic Wedding Card"
            class="w-full h-full object-cover block"
          />

          <!-- 1. Dynamic Monogram & Date Inside the Hanging Turquoise Heart -->
          <div
            class="absolute flex flex-col items-center justify-center text-center pointer-events-none"
            style="top: 19.8%; left: 37%; width: 43%; height: 14.5%;"
          >
            <div class="flex items-center justify-center gap-1.5 font-serif text-2xl sm:text-4xl font-bold text-slate-900 leading-none">
              <span>{{ monogramParts.first }}</span>
              <span class="font-script-en text-xl sm:text-3xl font-normal" :style="{ color: tealDark }">&amp;</span>
              <span>{{ monogramParts.second }}</span>
            </div>
            <div class="font-serif text-[10px] sm:text-xs font-bold text-slate-700 mt-1.5 tracking-widest">
              {{ shortNumericDate }}
            </div>
          </div>

          <!-- 2. Optional User-Uploaded Couple Photo (cleanly replaces silhouette with zero black overlap) -->
          <div
            v-if="heroPhoto"
            class="absolute overflow-hidden rounded-t-full rounded-b-2xl border-[2.5px] shadow-lg ring-4 ring-white/95 bg-white"
            style="top: 57.5%; left: 22.5%; width: 32.5%; height: 24.5%;"
            :style="{ borderColor: teal }"
          >
            <img :src="heroPhoto" :alt="hostLine" class="w-full h-full object-cover" />
          </div>

          <!-- 3. Dynamic Groom & Bride Names Beside the Romantic Silhouette -->
          <div
            class="absolute flex flex-col items-center justify-center text-center px-1 pointer-events-none"
            style="top: 70%; left: 54%; width: 44%; height: 15%;"
          >
            <div class="text-[12px] sm:text-sm font-extrabold tracking-wider uppercase text-slate-900 leading-tight kh-text">
              {{ groomLabel }}
            </div>
            <div class="font-script-en text-2xl sm:text-3xl text-slate-900 leading-none my-0.5">
              And
            </div>
            <div class="text-[12px] sm:text-sm font-extrabold tracking-wider uppercase text-slate-900 leading-tight kh-text">
              {{ brideLabel }}
            </div>
          </div>

          <!-- 4. Dynamic Ceremony Date Line Above the LOVE Banner -->
          <div
            class="absolute flex items-center justify-center text-center pointer-events-none"
            style="top: 85.4%; left: 34%; width: 63%; height: 4%;"
          >
            <span class="font-serif text-[10px] sm:text-xs font-bold tracking-widest uppercase text-slate-900">
              ON {{ formattedUpperDate }}
            </span>
          </div>
        </div>

        <!-- Sticky Open Card Button (always visible at bottom of viewport) -->
        <div class="sticky bottom-0 z-20 w-full px-5 py-3.5 bg-white/95 backdrop-blur border-t border-teal-100 text-center">
          <button
            type="button"
            class="inv-open-pulse w-full py-3 px-6 rounded-full text-sm font-bold text-white shadow-lg kh-text transition hover:brightness-105"
            :style="{ background: `linear-gradient(135deg, ${teal} 0%, ${tealDark} 100%)` }"
            @click="opened = true"
          >
            {{ config.ctaButtonText || 'បើកធៀបអញ្ជើញ • Open Classic Card' }}
          </button>
        </div>
      </div>

      <!-- ==================== OPENED INNER & BACK PANEL (Double Turquoise Frame) ==================== -->
      <div v-else class="p-4 sm:p-5 bg-white space-y-5">
        <div class="rounded-xl p-1.5 border-[2.5px]" :style="{ borderColor: teal }">
          <div class="rounded-lg border p-5 sm:p-6 text-center space-y-5" :style="{ borderColor: teal }">
            <!-- Header -->
            <div>
              <div class="font-moul text-lg" :style="{ color: tealDark }">សិរីមង្គលអាពាហ៍ពិពាហ៍</div>
              <div class="font-script-en text-4xl text-slate-900 mt-1">{{ hostLine }}</div>
              <div class="text-xs font-semibold text-slate-500 kh-text mt-0.5">{{ eventTitle }}</div>
            </div>

            <!-- Couple Hero Photo if uploaded -->
            <div v-if="heroPhoto" class="mx-auto max-w-[240px] rounded-t-full rounded-b-2xl overflow-hidden border-[3px] shadow-md" :style="{ borderColor: teal }">
              <img :src="heroPhoto" :alt="hostLine" class="w-full h-60 object-cover" />
            </div>

            <!-- Parents Info (មាតាបិតាទាំងសងខាង) -->
            <div
              v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
              class="grid grid-cols-2 gap-3 rounded-2xl p-3.5 border text-xs"
              :style="{ backgroundColor: `${teal}14`, borderColor: `${teal}66` }"
            >
              <div class="space-y-0.5">
                <div class="font-moul text-[11px]" :style="{ color: tealDark }">មាតាបិតាកូនកម្លោះ</div>
                <div v-if="weddingDetails.groomFather" class="font-bold kh-text">{{ weddingDetails.groomFather }}</div>
                <div v-if="weddingDetails.groomMother" class="font-bold kh-text">{{ weddingDetails.groomMother }}</div>
              </div>
              <div class="space-y-0.5 border-l pl-2" :style="{ borderColor: `${teal}50` }">
                <div class="font-moul text-[11px]" :style="{ color: tealDark }">មាតាបិតាកូនក្រមុំ</div>
                <div v-if="weddingDetails.brideFather" class="font-bold kh-text">{{ weddingDetails.brideFather }}</div>
                <div v-if="weddingDetails.brideMother" class="font-bold kh-text">{{ weddingDetails.brideMother }}</div>
              </div>
            </div>

            <!-- Personalized Guest Badge -->
            <div
              class="inline-block px-4 py-2 rounded-xl border text-sm font-moul"
              :style="{ backgroundColor: `${teal}18`, borderColor: teal, color: '#111111' }"
            >
              ភ្ញៀវកិត្តិយស៖ {{ guestDisplayName }}
            </div>

            <!-- Formal Greeting -->
            <p class="text-xs sm:text-sm leading-relaxed text-slate-700 kh-text">
              {{ greetingText }}
            </p>

            <!-- Venue, Ceremony Date & Google Map -->
            <div
              v-if="config.sections.googleMap"
              class="rounded-2xl p-4 border-2 border-dashed space-y-1.5"
              :style="{ borderColor: teal, backgroundColor: '#f7fdfc' }"
            >
              <div class="text-sm font-extrabold text-slate-900 kh-text">{{ venueName }}</div>
              <div v-if="venueAddress" class="text-xs text-slate-600 kh-text">{{ venueAddress }}</div>
              <div class="text-xs font-bold kh-text" :style="{ color: tealDark }">
                {{ weddingDetails?.ceremonyDateKh || formattedUpperDate }}
              </div>
              <div v-if="mapUrl" class="pt-2">
                <a
                  :href="mapUrl"
                  target="_blank"
                  rel="noopener"
                  class="inline-flex items-center px-5 py-2 rounded-full text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition"
                >
                  បើកផែនទី Google Maps &rarr;
                </a>
              </div>
            </div>

            <!-- Schedule -->
            <div v-if="config.sections.schedule && schedule.length" class="space-y-2 text-left">
              <div class="font-moul text-sm text-center mb-2" :style="{ color: tealDark }">កម្មវិធីសិរីមង្គល</div>
              <div
                v-for="(item, idx) in schedule"
                :key="idx"
                class="flex items-start gap-2.5 p-2.5 rounded-xl border text-xs"
                :style="{ borderColor: `${teal}55`, backgroundColor: '#f7fdfc' }"
              >
                <span class="px-2 py-0.5 rounded-md font-bold text-white shrink-0" :style="{ backgroundColor: tealDark }">
                  {{ item.time }}
                </span>
                <span class="font-semibold kh-text text-slate-800">{{ item.title }}</span>
              </div>
            </div>

            <!-- Uploaded Photos 3D Flying Orbit Gallery (Click any photo to pop up!) -->
            <div v-if="galleryImages && galleryImages.length" class="space-y-3">
              <PhotoOrbit3D
                :images="galleryImages"
                :moments="weddingDetails?.photoMoments || []"
                title="កម្រងរូបភាពអនុស្សាវរីយ៍ 3D"
                :accent-color="teal"
                :compact="compact"
              />
            </div>

            <!-- KHQR Digital Gift -->
            <div
              v-if="config.sections.khqrGift && (compact || khqrGift?.enabled)"
              class="rounded-2xl p-4 border text-center space-y-2"
              :style="{ borderColor: `${teal}70`, backgroundColor: `${teal}0F` }"
            >
              <div class="font-moul text-sm" :style="{ color: tealDark }">ចងដៃឌីជីថល (KHQR)</div>
              <img v-if="khqrGift?.qrImageUrl" :src="khqrGift.qrImageUrl" alt="KHQR" class="w-36 h-36 object-contain mx-auto rounded-xl bg-white p-2 border" />
              <div v-else class="w-32 h-32 mx-auto rounded-xl bg-white border border-dashed flex items-center justify-center text-xs font-bold" :style="{ borderColor: teal, color: tealDark }">
                KHQR
              </div>
              <div class="text-xs font-extrabold">{{ khqrGift?.bankName || 'ABA Bank (KHQR)' }}</div>
              <div class="text-xs text-slate-600">{{ khqrGift?.accountName || hostLine }}</div>
            </div>

            <!-- Native RSVP Slot -->
            <div v-if="config.sections.rsvp" class="rounded-2xl p-4 border text-left" :style="{ borderColor: `${teal}65` }">
              <slot name="rsvp">
                <div class="font-moul text-sm text-center mb-1" :style="{ color: tealDark }">បញ្ជាក់ការចូលរួម &bull; RSVP</div>
                <p class="text-xs text-center text-slate-500 kh-text">ភ្ញៀវកិត្តិយសអាចបញ្ជាក់ការចូលរួម និងផ្ញើពាក្យជូនពរនៅទីនេះ។</p>
              </slot>
            </div>

            <!-- Authentic Black Floral & Lovebird Thank-You Wreath (Left Panel of Classic Card) -->
            <div class="mx-auto max-w-xs pt-2">
              <img
                src="/templates/turquoise-lovebird-card/thankyou-wreath.jpg"
                alt="សេចក្តីថ្លែងអំណរគុណ"
                class="w-full h-auto rounded-xl mix-blend-multiply"
              />
            </div>

            <div class="pt-1">
              <button
                v-if="config.sections.envelopeIntro"
                type="button"
                class="text-xs font-bold underline text-slate-500 hover:text-slate-900"
                @click="opened = false"
              >
                Back to Cover
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { EventScheduleItem, KhqrGiftInfo, TemplateUiConfig, WeddingDetails } from '~/types/invitation'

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
  schedule: () => [],
  khqrGift: null,
  galleryImages: () => [],
  compact: false
})

const opened = ref(!props.config.sections.envelopeIntro)
watch(() => props.config.sections.envelopeIntro, (v) => { opened.value = !v })

const teal = computed(() => props.config.colors.primary || '#3ec6b6')
const tealDark = computed(() => '#20998b')

const heroPhoto = computed(() => (props.galleryImages && props.galleryImages.length ? props.galleryImages[0] : ''))

const groomLabel = computed(() => {
  if (props.weddingDetails?.groomName) return props.weddingDetails.groomName
  return (props.hostLine || 'SOKHA & DARA').split('&')[0]?.trim() || 'GROOM'
})

const brideLabel = computed(() => {
  if (props.weddingDetails?.brideName) return props.weddingDetails.brideName
  return (props.hostLine || 'SOKHA & DARA').split('&')[1]?.trim() || 'BRIDE'
})

const monogramParts = computed(() => {
  const first = (Array.from(groomLabel.value)[0] || 'S').toUpperCase()
  const second = (Array.from(brideLabel.value)[0] || 'D').toUpperCase()
  return { first, second }
})

const MONTHS = ['JANUARY', 'FEBRUARY', 'MARCH', 'APRIL', 'MAY', 'JUNE', 'JULY', 'AUGUST', 'SEPTEMBER', 'OCTOBER', 'NOVEMBER', 'DECEMBER']

const shortNumericDate = computed(() => {
  const dp = (props.eventDate || '').split('T')[0]?.split('-')
  if (!dp || dp.length !== 3) return '27-12-2026'
  return `${dp[2]}-${dp[1]}-${dp[0]}`
})

const formattedUpperDate = computed(() => {
  const dp = (props.eventDate || '').split('T')[0]?.split('-')
  if (!dp || dp.length !== 3) return '27 DECEMBER 2026'
  return `${Number(dp[2])} ${MONTHS[Number(dp[1]) - 1] || ''} ${dp[0]}`
})
</script>

<style scoped>
.tl-lace-sidebar {
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  width: 38px;
  background-color: #e6f9f6;
  border-right: 2px solid #3ec6b6;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='38' height='60' viewBox='0 0 38 60'%3E%3Cg fill='none' stroke='%233ec6b6' stroke-width='1.4'%3E%3Cpath d='M19 4 C29 10, 32 21, 19 30 C6 21, 9 10, 19 4 Z' fill='%233ec6b6' fill-opacity='0.22'/%3E%3Cpath d='M19 30 C30 38, 30 51, 19 56 C8 51, 8 38, 19 30 Z' fill='%233ec6b6' fill-opacity='0.14'/%3E%3Ccircle cx='19' cy='17' r='3.5' fill='%233ec6b6'/%3E%3Ccircle cx='19' cy='43' r='2.8' fill='%233ec6b6'/%3E%3C/g%3E%3C/svg%3E");
  background-repeat: repeat-y;
}
</style>
