<template>
  <div
    class="orbit-wrapper relative w-full overflow-hidden rounded-3xl border select-none py-6 px-3 sm:py-8"
    :style="isLight
      ? {
          borderColor: `${accentColor}66`,
          background: 'radial-gradient(ellipse at 50% 32%, #ffffff 0%, #f2fbfa 52%, #fcf3de 100%)'
        }
      : {
          borderColor: `${accentColor}55`,
          background: 'radial-gradient(ellipse at 50% 45%, #2b2113 0%, #140f09 55%, #090705 100%)'
        }"
  >
    <!-- Glowing Golden Bokeh & Dust Particles (Deterministic for SSR safety) -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
      <span
        v-for="dot in bokehDots"
        :key="dot.id"
        class="absolute rounded-full orbit-bokeh"
        :style="{
          left: dot.left,
          top: dot.top,
          width: dot.size,
          height: dot.size,
          opacity: isLight ? dot.opacity * 0.75 : dot.opacity,
          background: isLight
            ? 'radial-gradient(circle, rgba(212,175,55,0.55) 0%, rgba(62,198,182,0.18) 60%, transparent 100%)'
            : 'radial-gradient(circle, rgba(255,224,140,0.95) 0%, rgba(212,175,55,0.2) 60%, transparent 100%)',
          animationDelay: dot.delay
        }"
      />
      <!-- Sweeping Golden Orbital Light Trails (SVG) -->
      <svg viewBox="0 0 600 380" class="absolute inset-0 w-full h-full" :class="isLight ? 'opacity-65' : 'opacity-55'" preserveAspectRatio="none">
        <defs>
          <linearGradient id="orbitGoldGrad" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#D4AF37" stop-opacity="0" />
            <stop offset="30%" :stop-color="isLight ? '#C99726' : '#FDE68A'" stop-opacity="0.75" />
            <stop offset="70%" :stop-color="isLight ? '#3EC6B6' : '#D4AF37'" stop-opacity="0.55" />
            <stop offset="100%" stop-color="#D4AF37" stop-opacity="0" />
          </linearGradient>
        </defs>
        <ellipse cx="300" cy="245" rx="265" ry="72" fill="none" stroke="url(#orbitGoldGrad)" stroke-width="1.8" transform="rotate(-4 300 245)" />
        <ellipse cx="300" cy="252" rx="235" ry="58" fill="none" stroke="url(#orbitGoldGrad)" stroke-width="1.1" stroke-opacity="0.7" transform="rotate(3 300 252)" />
        <ellipse cx="300" cy="238" rx="285" ry="88" fill="none" stroke="url(#orbitGoldGrad)" stroke-width="0.9" stroke-opacity="0.45" transform="rotate(-7 300 238)" />
      </svg>
    </div>

    <!-- Optional Section Heading -->
    <div v-if="title" class="relative z-20 text-center mb-2">
      <div
        class="text-[10px] font-bold uppercase tracking-[0.22em] mb-0.5"
        :style="{ color: isLight ? '#20998b' : 'rgba(252,211,77,0.85)' }"
      >
        3D MEMORY GALLERY
      </div>
      <h2
        class="text-lg font-bold font-moulpali"
        :class="isLight ? 'orbit-gold-title' : 'text-amber-100'"
      >
        {{ title }}
      </h2>
    </div>

    <!-- 3D Perspective Stage (Hero Portrait elevated cleanly above the lower 3D Orbiting Halo) -->
    <div
      class="orbit-stage relative mx-auto flex flex-col items-center justify-start pt-2"
      :class="compact ? 'h-[330px]' : 'h-[375px] sm:h-[425px]'"
      @mouseenter="isHovered = true"
      @mouseleave="isHovered = false"
    >
      <!-- Center Featured Hero Portrait (Bridal Arch in Light Wedding Mode; Click to Pop Up) -->
      <button
        type="button"
        class="orbit-center-frame relative z-20 bg-white p-1.5 sm:p-2 transition-all duration-500 cursor-pointer hover:scale-[1.03] focus:outline-none"
        :class="[
          compact ? 'w-[144px] h-[196px]' : 'w-[166px] h-[226px] sm:w-[196px] sm:h-[266px]',
          isLight ? 'rounded-t-full rounded-b-2xl border-2 border-[#d4af37]/80 orbit-center-light' : ''
        ]"
        title="Click to zoom photo"
        @click="openLightbox(activeIndex)"
      >
        <img
          :src="displayPhotos[activeIndex]?.src"
          :alt="displayPhotos[activeIndex]?.title || 'Featured Couple Memory'"
          class="w-full h-full object-cover block"
          :class="isLight ? 'rounded-t-full rounded-b-xl' : ''"
        />
        <div
          v-if="displayPhotos[activeIndex]?.title"
          class="absolute inset-x-2 bottom-2 backdrop-blur-sm text-[10px] font-bold px-2 py-0.5 text-center truncate kh-text"
          :class="isLight ? 'rounded-lg bg-white/88 text-[#8d6310] border border-[#d4af37]/40' : 'bg-black/55 text-amber-100'"
        >
          {{ displayPhotos[activeIndex].title }}
        </div>
      </button>

      <!-- 3D Rotating Halo Ring positioned smoothly below the portrait's face so it NEVER blocks the couple -->
      <div
        class="orbit-ring absolute inset-x-0 flex items-center justify-center pointer-events-none"
        :class="[
          compact ? 'top-[62%] h-[110px]' : 'top-[63%] h-[125px]',
          { 'orbit-paused': paused || isHovered || lightboxOpen }
        ]"
      >
        <button
          v-for="(item, idx) in ringPhotos"
          :key="`${item.src}-${idx}`"
          type="button"
          class="orbit-card pointer-events-auto absolute bg-white p-1 cursor-pointer transition-transform duration-300 hover:brightness-110 focus:outline-none"
          :class="[
            compact ? 'w-[74px] h-[56px]' : 'w-[86px] h-[64px] sm:w-[104px] sm:h-[78px]',
            isLight ? 'rounded-xl border border-[#d4af37]/75 orbit-card-light' : 'rounded-md'
          ]"
          :style="getOrbitCardStyle(idx, ringPhotos.length)"
          :title="item.title || `View Moment ${idx + 1}`"
          @click="openLightbox(item.originalIndex)"
        >
          <img
            :src="item.src"
            :alt="item.title || `Memory ${idx + 1}`"
            loading="lazy"
            class="w-full h-full object-cover block"
            :class="isLight ? 'rounded-lg' : 'rounded-sm'"
          />
        </button>
      </div>
    </div>

    <!-- Full-Screen Luxury Photo Lightbox Pop-Up Modal -->
    <Teleport to="body">
      <div
        v-if="lightboxOpen && displayPhotos[activeIndex]"
        class="fixed inset-0 z-[999] bg-black/88 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 orbit-popup-fade"
        @click.self="closeLightbox"
      >
        <div class="relative max-w-2xl w-full flex flex-col items-center orbit-popup-scale">
          <!-- Top Bar -->
          <div class="w-full flex items-center justify-between text-amber-200 mb-3 px-1">
            <span class="text-xs font-bold tracking-widest uppercase">
              {{ activeIndex + 1 }} / {{ displayPhotos.length }}
            </span>
            <button
              type="button"
              aria-label="Close photo"
              class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white text-lg font-bold flex items-center justify-center transition"
              @click="closeLightbox"
            >
              &times;
            </button>
          </div>

          <!-- Framed Full Photo -->
          <div class="relative w-full bg-white p-2 sm:p-3 rounded-2xl shadow-2xl border-2 border-amber-400/60">
            <img
              :src="displayPhotos[activeIndex].src"
              :alt="displayPhotos[activeIndex].title || 'Wedding Memory'"
              class="w-full max-h-[70vh] object-contain rounded-xl bg-slate-950"
            />
          </div>

          <!-- Caption & Prev/Next Controls -->
          <div class="w-full mt-4 flex items-center justify-between gap-3 text-white">
            <button
              type="button"
              class="px-4 py-2 rounded-full text-xs font-bold border border-amber-400/50 bg-black/50 text-amber-200 hover:bg-amber-500/25 transition shrink-0"
              @click="prevPhoto"
            >
              &larr; Prev
            </button>

            <div class="text-center min-w-0">
              <div class="text-sm sm:text-base font-extrabold text-amber-200 kh-text truncate">
                {{ displayPhotos[activeIndex].title || `Moment ${activeIndex + 1}` }}
              </div>
              <p v-if="displayPhotos[activeIndex].caption" class="text-xs text-amber-100/80 kh-text mt-0.5 line-clamp-2">
                {{ displayPhotos[activeIndex].caption }}
              </p>
            </div>

            <button
              type="button"
              class="px-4 py-2 rounded-full text-xs font-bold border border-amber-400/50 bg-black/50 text-amber-200 hover:bg-amber-500/25 transition shrink-0"
              @click="nextPhoto"
            >
              Next &rarr;
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Bottom Caption & Spin Controls -->
    <div class="relative z-20 mt-2 flex flex-wrap items-center justify-between gap-2 px-3">
      <div
        class="text-xs kh-text truncate max-w-[65%]"
        :class="isLight ? 'text-[#8d6310]' : 'text-amber-100/90'"
      >
        <span class="font-bold" :style="{ color: isLight ? '#9a6c0f' : '#fcd34d' }">{{ displayPhotos[activeIndex]?.title || `Moment ${activeIndex + 1}` }}</span>
        <span v-if="displayPhotos[activeIndex]?.caption" class="opacity-80"> &mdash; {{ displayPhotos[activeIndex].caption }}</span>
      </div>
      <div class="flex items-center gap-1.5">
        <button
          type="button"
          class="px-2.5 py-1 rounded-full text-[10px] font-bold border transition"
          :class="isLight
            ? 'border-[#d4af37]/60 bg-white/85 text-[#8d6310] hover:bg-amber-50'
            : 'border-amber-400/40 bg-black/40 text-amber-200 hover:bg-amber-500/20'"
          @click="prevPhoto"
        >
          &larr;
        </button>
        <button
          type="button"
          class="px-2.5 py-1 rounded-full text-[10px] font-bold border transition"
          :class="isLight
            ? 'border-[#d4af37]/60 bg-white/85 text-[#8d6310] hover:bg-amber-50'
            : 'border-amber-400/40 bg-black/40 text-amber-200 hover:bg-amber-500/20'"
          @click="paused = !paused"
        >
          {{ paused ? 'Play 3D' : 'Pause' }}
        </button>
        <button
          type="button"
          class="px-2.5 py-1 rounded-full text-[10px] font-bold border transition"
          :class="isLight
            ? 'border-[#d4af37]/60 bg-white/85 text-[#8d6310] hover:bg-amber-50'
            : 'border-amber-400/40 bg-black/40 text-amber-200 hover:bg-amber-500/20'"
          @click="nextPhoto"
        >
          &rarr;
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { PhotoMomentMeta } from '~/types/invitation'

const props = withDefaults(defineProps<{
  images: string[]
  moments?: PhotoMomentMeta[]
  title?: string
  accentColor?: string
  compact?: boolean
  theme?: 'dark-gold' | 'light-wedding'
}>(), {
  moments: () => [],
  title: 'កម្រងរូបភាព 3D',
  accentColor: '#D4AF37',
  compact: false,
  theme: 'dark-gold'
})

const isLight = computed(() => props.theme === 'light-wedding')

const activeIndex = ref(0)
const paused = ref(false)
const isHovered = ref(false)
const lightboxOpen = ref(false)

const displayPhotos = computed(() => {
  const list = (props.images || []).filter(Boolean)
  return list.map((src, i) => ({
    src,
    originalIndex: i,
    title: props.moments?.[i]?.title || `Moment ${i + 1}`,
    caption: props.moments?.[i]?.caption || ''
  }))
})

// Build 8 evenly spaced orbiting cards around the center portrait (repeating cleanly if user uploaded fewer)
const ringPhotos = computed(() => {
  const srcList = displayPhotos.value
  if (!srcList.length) return []
  const targetCount = Math.min(10, Math.max(8, srcList.length))
  const out: Array<{ src: string; originalIndex: number; title: string; caption: string }> = []
  for (let i = 0; i < targetCount; i++) {
    out.push(srcList[(i + 1) % srcList.length])
  }
  return out
})

function getOrbitCardStyle(idx: number, total: number) {
  const angle = (360 / Math.max(1, total)) * idx
  const radius = props.compact ? 150 : 210
  const yWave = Math.round(Math.sin((angle * Math.PI) / 180) * (props.compact ? 10 : 14))
  return {
    transform: `rotateY(${angle}deg) translateZ(${radius}px) translateY(${yWave}px)`
  }
}

function openLightbox(origIdx: number) {
  activeIndex.value = origIdx
  lightboxOpen.value = true
}

function closeLightbox() {
  lightboxOpen.value = false
}

function onKeydown(e: KeyboardEvent) {
  if (!lightboxOpen.value) return
  if (e.key === 'Escape') closeLightbox()
  else if (e.key === 'ArrowRight') nextPhoto()
  else if (e.key === 'ArrowLeft') prevPhoto()
}

onMounted(() => {
  if (import.meta.client) window.addEventListener('keydown', onKeydown)
})

onUnmounted(() => {
  if (import.meta.client) window.removeEventListener('keydown', onKeydown)
})

function prevPhoto() {
  const n = displayPhotos.value.length
  if (!n) return
  activeIndex.value = (activeIndex.value - 1 + n) % n
}

function nextPhoto() {
  const n = displayPhotos.value.length
  if (!n) return
  activeIndex.value = (activeIndex.value + 1) % n
}

const bokehDots = [
  { id: 1, left: '12%', top: '16%', size: '18px', opacity: 0.45, delay: '0s' },
  { id: 2, left: '26%', top: '12%', size: '10px', opacity: 0.65, delay: '1.1s' },
  { id: 3, left: '78%', top: '14%', size: '24px', opacity: 0.35, delay: '0.6s' },
  { id: 4, left: '88%', top: '34%', size: '8px', opacity: 0.75, delay: '2.2s' },
  { id: 5, left: '16%', top: '76%', size: '14px', opacity: 0.5, delay: '1.5s' },
  { id: 6, left: '64%', top: '82%', size: '20px', opacity: 0.4, delay: '0.9s' },
  { id: 7, left: '44%', top: '8%', size: '7px', opacity: 0.8, delay: '1.8s' },
  { id: 8, left: '72%', top: '68%', size: '9px', opacity: 0.7, delay: '2.5s' },
  { id: 9, left: '8%', top: '46%', size: '11px', opacity: 0.55, delay: '0.4s' },
  { id: 10, left: '92%', top: '72%', size: '15px', opacity: 0.42, delay: '1.3s' }
]
</script>

<style scoped>
.orbit-stage {
  perspective: 1100px;
  transform-style: preserve-3d;
}

.orbit-gold-title {
  background: linear-gradient(135deg, #9a6c0f 0%, #c99726 50%, #8f620d 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.orbit-center-frame {
  box-shadow: 0 18px 45px rgba(0, 0, 0, 0.65), 0 0 28px rgba(212, 175, 55, 0.25);
}

.orbit-center-light {
  box-shadow: 0 16px 36px rgba(184, 134, 24, 0.22), 0 0 24px rgba(62, 198, 182, 0.16);
}

.orbit-ring {
  transform-style: preserve-3d;
  animation: orbitSpin3d 24s linear infinite;
}

.orbit-paused {
  animation-play-state: paused;
}

.orbit-card {
  box-shadow: 0 10px 26px rgba(0, 0, 0, 0.55), 0 0 14px rgba(212, 175, 55, 0.22);
  backface-visibility: visible;
}

.orbit-card-light {
  box-shadow: 0 10px 24px rgba(141, 99, 16, 0.2), 0 0 12px rgba(212, 175, 55, 0.28);
}

.orbit-bokeh {
  animation: bokehTwinkle 4.5s ease-in-out infinite;
}

@keyframes orbitSpin3d {
  from {
    transform: rotateX(-14deg) rotateY(0deg);
  }
  to {
    transform: rotateX(-14deg) rotateY(360deg);
  }
}

@keyframes bokehTwinkle {
  0%, 100% {
    transform: scale(0.9);
    opacity: 0.35;
  }
  50% {
    transform: scale(1.25);
    opacity: 0.85;
  }
}

.orbit-popup-fade {
  animation: popupFadeIn 0.22s ease-out forwards;
}

.orbit-popup-scale {
  animation: popupScaleIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

@keyframes popupFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes popupScaleIn {
  from { opacity: 0; transform: scale(0.88) translateY(12px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}
</style>
