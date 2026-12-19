<template>
  <div class="w-full py-2 select-none">
    <!-- Section Heading -->
    <div v-if="title" class="text-center mb-4">
      <div
        class="text-[10px] font-bold uppercase tracking-[0.22em] mb-0.5"
        :style="{ color: darkMode ? 'rgba(252,211,77,0.85)' : '#20998b' }"
      >
        WEDDING MEMORIES
      </div>
      <h2
        class="text-base sm:text-lg font-bold font-moul"
        :class="darkMode ? 'text-amber-100' : 'polaroid-gold-title'"
      >
        {{ title }}
      </h2>
    </div>

    <!-- 2-Column Teabka-Style Gold-Taped Polaroid Scrapbook Grid -->
    <div class="grid grid-cols-2 gap-3 sm:gap-4 px-1">
      <button
        v-for="(item, idx) in displayPhotos"
        :key="`${item.src}-${idx}`"
        type="button"
        class="group relative bg-white p-1.5 sm:p-2 pb-5 sm:pb-6 shadow-[0_8px_22px_rgba(141,99,16,0.18)] border border-amber-100/90 transition-all duration-300 hover:rotate-0 hover:scale-[1.03] hover:z-10 hover:shadow-[0_14px_30px_rgba(141,99,16,0.28)] cursor-pointer focus:outline-none text-center"
        :class="getTiltClass(idx)"
        :title="item.title"
        @click="openLightbox(idx)"
      >
        <!-- Translucent Gold Washi Tape Strip at Top-Center -->
        <span
          aria-hidden="true"
          class="pointer-events-none absolute -top-1.5 left-1/2 -translate-x-1/2 w-9 sm:w-11 h-2.5 rounded-[2px] shadow-xs"
          :style="{
            background: 'linear-gradient(90deg, rgba(212,175,55,0.62) 0%, rgba(246,216,120,0.85) 50%, rgba(196,154,44,0.65) 100%)',
            transform: idx % 2 === 0 ? 'translateX(-50%) rotate(-1.5deg)' : 'translateX(-50%) rotate(1.5deg)'
          }"
        />

        <!-- Uniform 3:4 Portrait Wedding Photo (object-top keeps faces framed cleanly) -->
        <div class="w-full aspect-[3/4] overflow-hidden bg-amber-50/40">
          <img
            :src="item.src"
            :alt="item.title"
            loading="lazy"
            class="w-full h-full object-cover object-top block transition-transform duration-500 group-hover:scale-105"
          />
        </div>

        <!-- Delicate Centered Polaroid Caption -->
        <div
          class="mt-1.5 text-[10px] sm:text-[11px] font-serif italic tracking-wide truncate px-1 kh-text"
          style="color: #8d6310;"
        >
          {{ item.title }}
        </div>
      </button>
    </div>

    <!-- Full-Screen Luxury Polaroid Lightbox Pop-Up Modal -->
    <Teleport to="body">
      <div
        v-if="lightboxOpen && displayPhotos[activeIndex]"
        class="fixed inset-0 z-[999] bg-black/85 backdrop-blur-md flex items-center justify-center p-4 sm:p-6 polaroid-fade"
        @click.self="closeLightbox"
      >
        <div class="relative max-w-xl w-full flex flex-col items-center polaroid-pop">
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

          <!-- Large Framed Polaroid -->
          <div class="relative w-full bg-white p-2.5 sm:p-3.5 pb-6 rounded-sm shadow-2xl border border-amber-200/80">
            <span
              aria-hidden="true"
              class="pointer-events-none absolute -top-2 left-1/2 -translate-x-1/2 w-16 h-3.5 rounded-[2px]"
              style="background: linear-gradient(90deg, rgba(212,175,55,0.7) 0%, rgba(246,216,120,0.92) 50%, rgba(196,154,44,0.7) 100%);"
            />
            <img
              :src="displayPhotos[activeIndex].src"
              :alt="displayPhotos[activeIndex].title"
              class="w-full max-h-[68vh] object-contain bg-amber-50/30"
            />
            <div class="mt-3 text-center">
              <div class="text-sm sm:text-base font-bold font-serif italic kh-text" style="color: #8d6310;">
                {{ displayPhotos[activeIndex].title }}
              </div>
              <p
                v-if="displayPhotos[activeIndex].caption"
                class="text-xs mt-0.5 kh-text"
                style="color: #a47a22;"
              >
                {{ displayPhotos[activeIndex].caption }}
              </p>
            </div>
          </div>

          <!-- Prev / Next Controls -->
          <div class="w-full mt-4 flex items-center justify-between gap-3">
            <button
              type="button"
              class="px-5 py-2 rounded-full text-xs font-bold border border-amber-400/60 bg-black/50 text-amber-200 hover:bg-amber-500/25 transition"
              @click="prevPhoto"
            >
              &larr; Prev
            </button>
            <button
              type="button"
              class="px-5 py-2 rounded-full text-xs font-bold border border-amber-400/60 bg-black/50 text-amber-200 hover:bg-amber-500/25 transition"
              @click="nextPhoto"
            >
              Next &rarr;
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import type { PhotoMomentMeta } from '~/types/invitation'

const props = withDefaults(defineProps<{
  images: string[]
  moments?: PhotoMomentMeta[]
  title?: string
  darkMode?: boolean
}>(), {
  moments: () => [],
  title: 'កម្រងរូបភាពអនុស្សាវរីយ៍',
  darkMode: false
})

const DEFAULT_CAPTIONS = [
  'Endless Love',
  'Our Beautiful Beginning',
  'Forever Together',
  'A Moment to Remember',
  'Two Hearts, One Soul',
  'Always & Forever'
]

const activeIndex = ref(0)
const lightboxOpen = ref(false)

const displayPhotos = computed(() => {
  const list = (props.images || []).filter(Boolean)
  return list.map((src, i) => ({
    src,
    title: props.moments?.[i]?.title || DEFAULT_CAPTIONS[i % DEFAULT_CAPTIONS.length],
    caption: props.moments?.[i]?.caption || ''
  }))
})

function getTiltClass(idx: number) {
  const mod = idx % 4
  if (mod === 0) return '-rotate-[1.4deg]'
  if (mod === 1) return 'rotate-[1.4deg] translate-y-1.5'
  if (mod === 2) return 'rotate-[1deg]'
  return '-rotate-[1.2deg] translate-y-1.5'
}

function openLightbox(idx: number) {
  activeIndex.value = idx
  lightboxOpen.value = true
}

function closeLightbox() {
  lightboxOpen.value = false
}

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
</script>

<style scoped>
.polaroid-gold-title {
  background: linear-gradient(135deg, #9a6c0f 0%, #c99726 50%, #8f620d 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.polaroid-fade {
  animation: pFade 0.2s ease-out forwards;
}

.polaroid-pop {
  animation: pPop 0.26s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

@keyframes pFade {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes pPop {
  from { opacity: 0; transform: scale(0.9) translateY(10px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}
</style>
