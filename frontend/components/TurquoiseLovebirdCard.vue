<template>
  <div
    class="w-full overflow-hidden transition-all duration-500"
    :class="compact ? 'rounded-[28px] border-[6px] border-slate-900 shadow-2xl' : 'min-h-screen bg-[#f0f9f8]'"
  >
    <div class="max-w-lg mx-auto bg-white min-h-full relative overflow-hidden shadow-xl text-[#111111]">
      <!-- ==================== FRONT COVER (Classic Turquoise Right Panel) ==================== -->
      <div
        v-if="config.sections.envelopeIntro && !opened"
        class="relative min-h-[580px] py-8 pr-5 pl-14 text-center flex flex-col items-center justify-center"
      >
        <!-- Left Vertical Turquoise Damask Lace Stripe -->
        <div class="tl-lace-sidebar" aria-hidden="true" />

        <!-- Guest Personalized Pill -->
        <div
          class="mb-4 px-4 py-2.5 rounded-2xl border max-w-xs w-full"
          :style="{ backgroundColor: `${teal}1A`, borderColor: teal }"
        >
          <div class="text-[10px] font-bold uppercase tracking-[0.14em]" :style="{ color: tealDark }">
            សូមគោរពអញ្ជើញ &bull; CORDIALLY INVITING
          </div>
          <div class="text-base font-moul text-slate-900 mt-0.5">
            {{ guestDisplayName }}
          </div>
        </div>

        <!-- Hanging Turquoise Heart Crest with Lovebirds -->
        <div class="relative w-56 mx-auto mb-2">
          <svg viewBox="0 0 260 220" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M18 28 H242" :stroke="teal" stroke-width="3" stroke-linecap="round" />
            <path d="M55 28 C55 44, 72 46, 82 36 M205 28 C205 44, 188 46, 178 36" :stroke="teal" stroke-width="2" />
            <path d="M44 26 C46 14, 58 10, 66 15 C64 21, 56 26, 44 26 Z" :fill="teal" />
            <path d="M216 26 C214 14, 202 10, 194 15 C196 21, 204 26, 216 26 Z" :fill="teal" />
            <path d="M118 58 L122 48 L130 54 L138 48 L142 58 Z" :fill="teal" />
            <path d="M130 198 C130 198 34 142 34 86 C34 54 60 38 88 38 C108 38 122 50 130 64 C138 50 152 38 172 38 C200 38 226 54 226 86 C226 142 130 198 130 198 Z" :stroke="teal" stroke-width="4" fill="#f2fcfb" />
            <path d="M130 186 C130 186 45 136 45 88 C45 62 66 49 89 49 C106 49 121 60 130 74 C139 60 154 49 171 49 C194 49 215 62 215 88 C215 136 130 186 130 186 Z" :stroke="teal" stroke-width="1.2" stroke-dasharray="4 3" />
            <path d="M72 178 C60 194, 82 210, 102 198 M188 178 C200 194, 178 210, 158 198" :stroke="teal" stroke-width="2" stroke-linecap="round" />
          </svg>
          <div class="absolute inset-0 flex flex-col items-center justify-center pt-7">
            <div class="font-serif text-4xl font-bold tracking-wider text-slate-900 leading-none">
              {{ monogram }}
            </div>
            <div class="font-serif text-xs font-bold text-slate-700 mt-1 tracking-wider">
              {{ shortNumericDate }}
            </div>
          </div>
        </div>

        <!-- Script "Wedding day" -->
        <div class="font-script-en text-5xl text-slate-900 leading-tight mb-2">
          Wedding day
        </div>

        <!-- Romantic Silhouette (or User's Uploaded Photo #1) + Bold Couple Names -->
        <div class="grid grid-cols-2 items-center gap-3 w-full max-w-sm my-2">
          <div class="flex justify-center">
            <img
              v-if="heroPhoto"
              :src="heroPhoto"
              :alt="hostLine"
              class="w-32 h-40 object-cover rounded-t-full rounded-b-xl border-[3px] shadow-md"
              :style="{ borderColor: teal }"
            />
            <svg v-else viewBox="0 0 180 180" class="w-32 h-32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M52 36 C64 36, 74 46, 74 60 C74 72, 68 82, 64 88 L78 144 H22 L34 94 C36 82, 34 70, 34 58 C34 44, 42 36, 52 36 Z" fill="#111111" />
              <path d="M122 44 C134 44, 144 54, 144 68 C144 78, 138 86, 134 92 L154 148 H94 L110 96 C104 88, 100 78, 102 64 C104 52, 112 44, 122 44 Z" fill="#111111" />
              <circle cx="148" cy="60" r="11" fill="#111111" />
              <circle cx="136" cy="48" r="3" :fill="teal" />
              <circle cx="144" cy="46" r="2.5" :fill="teal" />
              <circle cx="72" cy="138" r="14" fill="#111111" />
              <circle cx="88" cy="144" r="12" :fill="teal" />
              <circle cx="60" cy="146" r="10" :fill="teal" />
            </svg>
          </div>
          <div class="text-center">
            <div class="text-sm font-extrabold tracking-wide uppercase text-slate-900 kh-text">
              {{ groomLabel }}
            </div>
            <div class="font-script-en text-3xl text-slate-900 my-0.5">And</div>
            <div class="text-sm font-extrabold tracking-wide uppercase text-slate-900 kh-text">
              {{ brideLabel }}
            </div>
          </div>
        </div>

        <div class="font-serif text-xs font-bold tracking-widest uppercase text-slate-900 mt-1">
          ON {{ formattedUpperDate }}
        </div>

        <div
          class="inline-flex items-center gap-2 mt-3 px-6 py-1 rounded-full border font-serif text-base font-bold tracking-[0.25em]"
          :style="{ borderColor: teal, backgroundColor: `${teal}18`, color: tealDark }"
        >
          &#10047; LOVE &#10047;
        </div>

        <button
          type="button"
          class="inv-open-pulse mt-5 px-7 py-3 rounded-full text-sm font-bold text-white shadow-lg kh-text transition hover:brightness-105"
          :style="{ background: `linear-gradient(135deg, ${teal} 0%, ${tealDark} 100%)` }"
          @click="opened = true"
        >
          {{ config.ctaButtonText || 'បើកធៀបអញ្ជើញ • Open Card' }}
        </button>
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

            <!-- Uploaded Photos Gallery -->
            <div v-if="galleryImages && galleryImages.length" class="space-y-3">
              <div class="font-moul text-sm" :style="{ color: tealDark }">កម្រងរូបភាពអនុស្សាវរីយ៍</div>
              <div class="grid grid-cols-2 gap-2.5">
                <div
                  v-for="(img, i) in galleryImages"
                  :key="i"
                  class="rounded-xl overflow-hidden border bg-white"
                  :style="{ borderColor: teal }"
                >
                  <img :src="img" :alt="weddingDetails?.photoMoments?.[i]?.title || `Moment ${i + 1}`" loading="lazy" class="w-full h-36 object-cover" />
                  <div v-if="weddingDetails?.photoMoments?.[i]?.title" class="p-1.5 text-[11px] font-bold kh-text truncate">
                    {{ weddingDetails.photoMoments[i].title }}
                  </div>
                </div>
              </div>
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

            <!-- Classic Black Floral Thank-You Wreath (សេចក្តីថ្លែងអំណរគុណ — Left Panel of Uploaded Card) -->
            <div class="mx-auto max-w-xs rounded-[26px] border-2 border-slate-900 p-5 bg-white shadow-[0_0_0_4px_#fff,0_0_0_5.5px_#111]">
              <div class="text-base mb-1">&#10047; &#9829; &#10047;</div>
              <div class="font-moul text-sm text-slate-900 mb-2">សេចក្តីថ្លែងអំណរគុណ</div>
              <p class="text-xs leading-relaxed text-slate-800 kh-text">
                សូមថ្លែងអំណរគុណ យ៉ាងជ្រាលជ្រៅចំពោះការអញ្ជើញចូលរួមជាភ្ញៀវកិត្តិយស ក្នុងពិធីអាពាហ៍ពិពាហ៍ កូនប្រុស - កូនស្រី របស់យើងខ្ញុំ សូមមានសេចក្តីសុខ សុភមង្គល គ្រប់ពេលវេលា កុំបីឃ្លាតឃ្លាឡើយ សូមអរគុណ!
              </p>
              <div class="text-lg mt-2">&#8734;</div>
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

const monogram = computed(() => {
  const a = Array.from(groomLabel.value)[0] || 'S'
  const b = Array.from(brideLabel.value)[0] || 'D'
  return `${a.toUpperCase()}${b.toUpperCase()}`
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
