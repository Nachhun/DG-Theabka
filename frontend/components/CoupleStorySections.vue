<template>
  <!-- ==================== MODE 1: MEET THE COUPLE + OUR LOVE STORY HISTORY ==================== -->
  <div v-if="mode === 'couple-and-story'" class="space-y-6">
    <!-- 1. Meet The Couple Dual Portrait Spotlight (កូនកម្លោះ & កូនក្រមុំ) -->
    <section
      class="inv-reveal rounded-3xl p-5 sm:p-6 shadow-xl border text-center space-y-4"
      :style="cardStyle"
    >
      <div>
        <div class="text-[10px] font-bold uppercase tracking-[0.22em]" :style="{ color: subAccent }">
          THE HAPPY COUPLE
        </div>
        <h2 class="text-base sm:text-lg font-bold font-moul mt-0.5" :class="headingClass" :style="headingInlineStyle">
          កូនកម្លោះ &amp; កូនក្រមុំ
        </h2>
      </div>

      <div class="grid grid-cols-2 gap-3 sm:gap-4">
        <!-- Groom Card -->
        <div class="rounded-2xl p-2.5 sm:p-3 border space-y-2 text-center" :style="tileStyle">
          <button
            type="button"
            class="block w-full aspect-[3/4] rounded-t-full rounded-b-xl overflow-hidden border-2 p-1 bg-white shadow-md cursor-pointer transition hover:scale-[1.02]"
            :style="{ borderColor: goldColor }"
            @click="openZoom(groomPhoto, groomName, 'កូនកម្លោះ • The Groom')"
          >
            <img :src="groomPhoto" :alt="groomName" loading="lazy" class="w-full h-full object-cover object-top rounded-t-full rounded-b-lg" />
          </button>
          <div>
            <div class="text-[9px] font-bold uppercase tracking-widest" :style="{ color: subAccent }">THE GROOM</div>
            <div class="text-xs sm:text-sm font-extrabold font-moulpali mt-0.5 truncate" :style="{ color: titleColor }">
              {{ groomName }}
            </div>
            <div v-if="weddingDetails?.groomFather || weddingDetails?.groomMother" class="text-[10px] opacity-80 kh-text mt-1 leading-snug">
              <div v-if="weddingDetails.groomFather">{{ weddingDetails.groomFather }}</div>
              <div v-if="weddingDetails.groomMother">{{ weddingDetails.groomMother }}</div>
            </div>
          </div>
        </div>

        <!-- Bride Card -->
        <div class="rounded-2xl p-2.5 sm:p-3 border space-y-2 text-center" :style="tileStyle">
          <button
            type="button"
            class="block w-full aspect-[3/4] rounded-t-full rounded-b-xl overflow-hidden border-2 p-1 bg-white shadow-md cursor-pointer transition hover:scale-[1.02]"
            :style="{ borderColor: goldColor }"
            @click="openZoom(bridePhoto, brideName, 'កូនក្រមុំ • The Bride')"
          >
            <img :src="bridePhoto" :alt="brideName" loading="lazy" class="w-full h-full object-cover object-top rounded-t-full rounded-b-lg" />
          </button>
          <div>
            <div class="text-[9px] font-bold uppercase tracking-widest" :style="{ color: subAccent }">THE BRIDE</div>
            <div class="text-xs sm:text-sm font-extrabold font-moulpali mt-0.5 truncate" :style="{ color: titleColor }">
              {{ brideName }}
            </div>
            <div v-if="weddingDetails?.brideFather || weddingDetails?.brideMother" class="text-[10px] opacity-80 kh-text mt-1 leading-snug">
              <div v-if="weddingDetails.brideFather">{{ weddingDetails.brideFather }}</div>
              <div v-if="weddingDetails.brideMother">{{ weddingDetails.brideMother }}</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Our Love Story / History Timeline (ប្រវត្តិស្នេហារបស់យើង) -->
    <section
      class="inv-reveal rounded-3xl p-5 sm:p-6 shadow-xl border space-y-5"
      :style="cardStyle"
    >
      <div class="text-center">
        <div class="text-[10px] font-bold uppercase tracking-[0.22em]" :style="{ color: subAccent }">
          OUR LOVE STORY &bull; HISTORY
        </div>
        <h2 class="text-base sm:text-lg font-bold font-moul mt-0.5" :class="headingClass" :style="headingInlineStyle">
          ប្រវត្តិស្នេហា និងអនុស្សាវរីយ៍
        </h2>
        <p class="text-xs opacity-80 kh-text mt-1 max-w-sm mx-auto">
          ដំណើរស្នេហាដ៏ផ្អែមល្ហែមពីថ្ងៃដំបូងរហូតដល់ថ្ងៃមង្គលការដ៏ពិសិដ្ឋរបស់យើងទាំងពីរ
        </p>
      </div>

      <!-- Alternating Story Chapters with Framed Photos -->
      <div class="relative space-y-4">
        <div
          v-for="(chapter, idx) in storyChapters"
          :key="idx"
          class="grid grid-cols-12 gap-3 sm:gap-4 items-center rounded-2xl p-3 border"
          :style="tileStyle"
        >
          <!-- Photo (Alternates Left/Right for Magazine Editorial Feel) -->
          <div :class="idx % 2 === 0 ? 'col-span-5 order-1' : 'col-span-5 order-2'">
            <button
              type="button"
              class="block w-full aspect-[4/5] rounded-xl overflow-hidden border-2 bg-white p-1 shadow-md cursor-pointer transition hover:scale-[1.03]"
              :style="{ borderColor: `${goldColor}AA` }"
              @click="openZoom(chapter.photo, chapter.title, chapter.story)"
            >
              <img :src="chapter.photo" :alt="chapter.title" loading="lazy" class="w-full h-full object-cover object-top rounded-lg" />
            </button>
          </div>

          <!-- Story Text -->
          <div :class="idx % 2 === 0 ? 'col-span-7 order-2 text-left' : 'col-span-7 order-1 text-right'" class="space-y-1 px-1">
            <span
              class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider text-white"
              :style="{ background: `linear-gradient(135deg, ${goldColor} 0%, #8d6310 100%)` }"
            >
              {{ chapter.badge }}
            </span>
            <h3 class="text-xs sm:text-sm font-extrabold font-moulpali leading-snug" :style="{ color: titleColor }">
              {{ chapter.title }}
            </h3>
            <p class="text-[11px] sm:text-xs leading-relaxed opacity-85 kh-text">
              {{ chapter.story }}
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ==================== MODE 2: ROMANTIC CLOSING PORTRAIT BANNER ==================== -->
  <section
    v-else-if="mode === 'closing-banner'"
    class="inv-reveal relative rounded-3xl overflow-hidden shadow-2xl border-2"
    :style="{ borderColor: `${goldColor}85` }"
  >
    <div class="relative h-64 sm:h-72 w-full">
      <img
        :src="closingPhoto"
        :alt="`${hostLine} Closing Portrait`"
        loading="lazy"
        class="w-full h-full object-cover object-center"
      />
      <div
        class="absolute inset-0"
        style="background: linear-gradient(180deg, rgba(15,10,5,0.12) 0%, rgba(15,10,5,0.35) 50%, rgba(25,16,6,0.88) 100%);"
      />
      <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6 text-center text-white space-y-1.5">
        <div class="text-[10px] font-bold uppercase tracking-[0.24em] text-amber-200">
          FOREVER &amp; ALWAYS
        </div>
        <div class="text-2xl sm:text-3xl font-script-en text-amber-100 drop-shadow">
          {{ hostLine }}
        </div>
        <p class="text-[11px] sm:text-xs text-amber-50/90 kh-text max-w-sm mx-auto leading-relaxed">
          សូមថ្លែងអំណរគុណយ៉ាងជ្រាលជ្រៅចំពោះវត្តមានដ៏ឧត្តុង្គឧត្តម និងពាក្យជូនពរដ៏មានតម្លៃរបស់ភ្ញៀវកិត្តិយសទាំងអស់។
        </p>
      </div>
    </div>
  </section>

  <!-- Simple Lightbox Zoom for Story Photos -->
  <Teleport to="body">
    <div
      v-if="zoomed"
      class="fixed inset-0 z-[999] bg-black/85 backdrop-blur-md flex items-center justify-center p-4"
      @click.self="zoomed = null"
    >
      <div class="relative max-w-lg w-full bg-white p-2.5 pb-5 rounded-xl shadow-2xl border-2 border-amber-300/80 text-center">
        <button
          type="button"
          class="absolute -top-3 -right-3 w-8 h-8 rounded-full bg-amber-600 text-white font-bold shadow-lg flex items-center justify-center"
          @click="zoomed = null"
        >
          &times;
        </button>
        <img :src="zoomed.src" :alt="zoomed.title" class="w-full max-h-[68vh] object-contain rounded-lg bg-amber-50/30" />
        <div class="mt-2.5 text-sm font-bold font-moulpali" style="color: #8d6310;">{{ zoomed.title }}</div>
        <p v-if="zoomed.caption" class="text-xs mt-1 kh-text" style="color: #a47a22;">{{ zoomed.caption }}</p>
      </div>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
import type { PhotoMomentMeta, WeddingDetails } from '~/types/invitation'

const props = withDefaults(defineProps<{
  mode: 'couple-and-story' | 'closing-banner'
  images?: string[]
  moments?: PhotoMomentMeta[]
  hostLine?: string
  weddingDetails?: WeddingDetails | null
  darkMode?: boolean
  accentColor?: string
  secondaryColor?: string
  surfaceBg?: string
}>(), {
  images: () => [],
  moments: () => [],
  hostLine: 'Vanpich & Hatha',
  weddingDetails: null,
  darkMode: false,
  accentColor: '#b88618',
  secondaryColor: '#20998b',
  surfaceBg: '#ffffff'
})

const BA_FALLBACKS = [
  '/templates/ba-vanpich-hatha/ba-02.webp',
  '/templates/ba-vanpich-hatha/ba-03.webp',
  '/templates/ba-vanpich-hatha/ba-07.webp',
  '/templates/ba-vanpich-hatha/ba-11.webp',
  '/templates/ba-vanpich-hatha/ba-16.webp',
  '/templates/ba-vanpich-hatha/ba-04.webp'
]

const photoPool = computed(() => {
  const userImgs = (props.images || []).filter(Boolean)
  if (userImgs.length >= 4) return userImgs
  return [...userImgs, ...BA_FALLBACKS]
})

const groomName = computed(() => {
  if (props.weddingDetails?.groomName) return props.weddingDetails.groomName
  return (props.hostLine || 'Vanpich & Hatha').split('&')[0]?.trim() || 'Vanpich'
})

const brideName = computed(() => {
  if (props.weddingDetails?.brideName) return props.weddingDetails.brideName
  return (props.hostLine || 'Vanpich & Hatha').split('&')[1]?.trim() || 'Hatha'
})

const groomPhoto = computed(() => photoPool.value[1] || photoPool.value[0] || BA_FALLBACKS[0])
const bridePhoto = computed(() => photoPool.value[2] || photoPool.value[0] || BA_FALLBACKS[1])
const closingPhoto = computed(() => {
  const userImgs = (props.images || []).filter(Boolean)
  if (userImgs.length >= 2) return userImgs[userImgs.length - 1]
  return '/templates/ba-vanpich-hatha/ba-04.webp'
})

const storyChapters = computed(() => {
  const p = photoPool.value
  const m = props.moments || []
  return [
    {
      badge: 'Chapter 01 • First Met',
      photo: p[1] || BA_FALLBACKS[0],
      title: m[1]?.title || 'ការជួបគ្នាលើកដំបូង • Where We Met',
      story: m[1]?.caption || 'ពីការស្គាល់គ្នាដោយចៃដន្យ ក្លាយជាមិត្តភាពដ៏កក់ក្តៅ និងជាការចាប់ផ្តើមនៃរឿងរ៉ាវស្នេហាដ៏ស្រស់ស្អាតរបស់យើង។'
    },
    {
      badge: 'Chapter 02 • Falling In Love',
      photo: p[3] || p[2] || BA_FALLBACKS[2],
      title: m[2]?.title || 'ដំណើរស្នេហា • Growing Together',
      story: m[2]?.caption || 'ឆ្លងកាត់គ្រប់ពេលវេលាសប្បាយរីករាយ និងការយល់ចិត្តគ្នា ធ្វើឱ្យយើងដឹងថាយើងចង់ដើរលើផ្លូវជីវិតជាមួយគ្នាជារៀងរហូត។'
    },
    {
      badge: 'Chapter 03 • The Proposal',
      photo: p[4] || p[0] || BA_FALLBACKS[3],
      title: m[3]?.title || 'ពាក្យសន្យាជារៀងរហូត • She Said Yes',
      story: m[3]?.caption || 'ថ្ងៃដ៏មានអត្ថន័យដែលយើងសម្រេចចិត្តចាប់ដៃគ្នាបង្កើតគ្រួសារដ៏កក់ក្តៅ ក្រោមពរជ័យពីមាតាបិតា និងភ្ញៀវកិត្តិយស។'
    }
  ]
})

const goldColor = computed(() => props.accentColor || '#b88618')
const subAccent = computed(() => (props.darkMode ? '#FDE68A' : props.secondaryColor || '#20998b'))
const titleColor = computed(() => (props.darkMode ? '#FEF3C7' : '#8d6310'))
const headingClass = computed(() => (props.darkMode ? 'text-amber-100' : 'story-gold-title'))
const headingInlineStyle = computed(() => ({}))

const cardStyle = computed(() => {
  if (props.darkMode) {
    return {
      backgroundColor: 'rgba(15, 5, 8, 0.44)',
      borderColor: `${goldColor.value}55`,
      color: '#FDF3D6',
      backdropFilter: 'blur(8px)'
    }
  }
  return {
    backgroundColor: props.surfaceBg || '#ffffff',
    borderColor: `${goldColor.value}45`,
    color: '#8d6310'
  }
})

const tileStyle = computed(() => {
  if (props.darkMode) {
    return {
      backgroundColor: 'rgba(0, 0, 0, 0.28)',
      borderColor: `${goldColor.value}38`,
      color: '#FEF3C7'
    }
  }
  return {
    backgroundColor: '#fffdf7',
    borderColor: `${goldColor.value}35`,
    color: '#8d6310'
  }
})

const zoomed = ref<{ src: string; title: string; caption?: string } | null>(null)
function openZoom(src: string, title: string, caption?: string) {
  zoomed.value = { src, title, caption }
}
</script>

<style scoped>
.story-gold-title {
  background: linear-gradient(135deg, #9a6c0f 0%, #c99726 50%, #8f620d 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
</style>
