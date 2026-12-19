<template>
  <div class="min-h-screen bg-gradient-to-b from-slate-50 via-white to-slate-100/70">
    <!-- Clean Customer-Facing Header + Category Filter -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 pb-6">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
          <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200/80 mb-3 kh-text">
            &#10022; ធៀបអញ្ជើញឌីជីថល &bull; Digital Invitations
          </span>
          <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight kh-text">
            Choose Your Invitation Template
          </h1>
          <p class="text-sm sm:text-base text-slate-500 mt-1.5 max-w-3xl kh-text">
            ជ្រើសរើសម៉ូតធៀបអញ្ជើញដ៏ប្រណីតសម្រាប់កម្មវិធីរបស់អ្នក មើលគំរូផ្ទាល់ និងផ្ញើជូនភ្ញៀវម្នាក់ៗដោយមានឈ្មោះផ្ទាល់ខ្លួន។
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <NuxtLink
            :to="user ? '/me' : '/register'"
            class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-md shadow-blue-700/20 transition"
          >
            {{ user ? 'My Orders & Events' : 'Create Your Invitation' }}
          </NuxtLink>
        </div>
      </div>

      <!-- Category Filter Pills + Search -->
      <div class="flex flex-wrap items-center justify-between gap-3 mt-7">
        <div class="flex flex-wrap items-center gap-2">
          <button
            v-for="cat in categories"
            :key="cat"
            type="button"
            class="px-4 py-2 rounded-full text-xs font-bold transition border"
            :class="selectedCategory === cat
              ? 'bg-slate-900 text-white border-slate-900 shadow-sm'
              : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300 hover:text-slate-900'"
            @click="selectedCategory = cat"
          >
            {{ cat }} ({{ categoryCount(cat) }})
          </button>
        </div>
        <input
          v-model="templateSearch"
          type="search"
          placeholder="Search templates..."
          class="px-4 py-2 rounded-full border border-slate-200 bg-white text-xs w-full sm:w-56 focus:outline-none focus:ring-2 focus:ring-blue-600"
        />
      </div>
    </section>

    <!-- 3D Invitation Template Showcase Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16">
      <div v-if="pending" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <div v-for="i in 3" :key="i" class="h-[460px] rounded-3xl bg-slate-200/70 animate-pulse" />
      </div>

      <div v-else-if="filteredTemplates.length === 0" class="bg-white rounded-3xl border border-slate-200 p-12 text-center">
        <p class="text-slate-600 font-semibold">No templates available in this category yet.</p>
      </div>

      <div v-else class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="tpl in filteredTemplates"
          :key="tpl.id"
          class="group template-3d-scene"
        >
          <div class="template-3d-card bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-lg shadow-slate-900/5 transition-all duration-500">
            <!-- 3D Floating Invitation Card Stage -->
            <div
              class="relative h-72 px-6 py-7 flex items-center justify-center overflow-hidden cursor-pointer"
              :style="{
                background: `radial-gradient(circle at 30% 20%, ${tpl.uiConfig.colors.primary}22, ${tpl.uiConfig.colors.background} 75%)`
              }"
              @click="previewTemplate = tpl"
            >
              <!-- Ambient 3D Glow -->
              <div
                class="absolute -bottom-10 -right-10 w-44 h-44 rounded-full blur-3xl opacity-30 pointer-events-none"
                :style="{ backgroundColor: tpl.uiConfig.colors.primary }"
              />

              <!-- Floating 3D Phone / Card Mockup -->
              <div
                class="floating-card w-52 rounded-2xl overflow-hidden text-center shadow-2xl border-2 relative transition-transform duration-500"
                :style="{
                  backgroundColor: tpl.uiConfig.colors.surface,
                  borderColor: `${tpl.uiConfig.colors.primary}85`,
                  color: tpl.uiConfig.colors.text
                }"
              >
                <!-- Full-Photo Custom Template Card Cover -->
                <div v-if="tpl.uiConfig.thumbnailUrl" class="relative h-60 flex flex-col justify-end p-4 text-white">
                  <img
                    :src="tpl.uiConfig.thumbnailUrl"
                    :alt="tpl.name"
                    loading="lazy"
                    class="absolute inset-0 w-full h-full object-cover"
                  />
                  <div
                    class="absolute inset-0"
                    :style="{ background: `linear-gradient(180deg, ${tpl.uiConfig.colors.background}35 0%, ${tpl.uiConfig.colors.background}E6 100%)` }"
                  />
                  <div class="relative z-10">
                    <div class="text-[9px] font-bold uppercase tracking-[0.14em] mb-1 text-amber-200 font-moulpali truncate">
                      {{ shortCardLabel(tpl.uiConfig.coverBadgeText) }}
                    </div>
                    <div
                      class="text-lg font-bold text-white mb-2 truncate"
                      :style="{ fontFamily: `'${tpl.uiConfig.fonts.heading}', 'Moulpali', 'Playfair Display', serif` }"
                    >
                      Sokha &amp; Dara
                    </div>
                    <div class="rounded-lg px-2 py-1.5 mb-2 text-[10px] font-bold kh-text border border-amber-300/50 bg-black/35 backdrop-blur-sm">
                      សូមគោរពអញ្ជើញ<br>លោក សុខ ដារ៉ា
                    </div>
                    <div
                      class="py-1.5 px-3 rounded-full text-[10px] font-bold text-slate-950 shadow-sm truncate kh-text"
                      :style="{ backgroundColor: tpl.uiConfig.colors.primary }"
                    >
                      {{ shortCardLabel(tpl.uiConfig.ctaButtonText) }}
                    </div>
                  </div>
                </div>

                <!-- Standard Theme Card Cover -->
                <div v-else class="p-5 relative">
                  <div class="absolute inset-0 rounded-2xl bg-gradient-to-tr from-transparent via-white/10 to-white/40 pointer-events-none" />

                  <div class="text-[9px] font-extrabold uppercase tracking-[0.12em] mb-2 truncate kh-text" :style="{ color: tpl.uiConfig.colors.primary }">
                    {{ shortCardLabel(tpl.uiConfig.coverBadgeText) }}
                  </div>

                  <div
                    class="text-xl font-bold mb-1.5"
                    :style="{
                      color: tpl.uiConfig.colors.accent,
                      fontFamily: `'${tpl.uiConfig.fonts.heading}', 'Noto Serif Khmer', serif`
                    }"
                  >
                    Sokha &amp; Dara
                  </div>

                  <div
                    class="rounded-xl px-2.5 py-2 my-2.5 text-[11px] font-bold kh-text border"
                    :style="{
                      backgroundColor: tpl.uiConfig.colors.background,
                      borderColor: `${tpl.uiConfig.colors.primary}30`,
                      color: tpl.uiConfig.colors.accent
                    }"
                  >
                    សូមគោរពអញ្ជើញ<br>លោក សុខ ដារ៉ា
                  </div>

                  <div
                    class="mt-2 py-1.5 px-3 rounded-full text-[10px] font-bold text-white shadow-sm truncate kh-text"
                    :style="{ backgroundColor: tpl.uiConfig.colors.primary }"
                  >
                    {{ shortCardLabel(tpl.uiConfig.ctaButtonText) }}
                  </div>
                </div>
              </div>

              <!-- Hover Preview Badge -->
              <div
                class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full backdrop-blur text-[11px] font-bold shadow-sm opacity-95 group-hover:opacity-100"
                :class="tpl.uiConfig.coverEffect === '3d-door' ? 'bg-amber-400 text-slate-950' : (tpl.uiConfig.coverEffect === 'curtain-ribbon' ? 'bg-sky-600 text-white' : (tpl.uiConfig.coverEffect === 'book-flip' ? 'bg-indigo-700 text-white' : (tpl.uiConfig.coverEffect === 'envelope-flap' ? 'bg-rose-600 text-white' : 'bg-white/90 text-slate-800')))"
              >
                {{ coverBadgeLabel(tpl.uiConfig.coverEffect) }}
              </div>
            </div>

            <!-- Template Info & Actions -->
            <div class="p-5">
              <div class="flex items-start justify-between gap-2 mb-1.5">
                <h2 class="text-lg font-extrabold text-slate-900">{{ tpl.name }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 shrink-0">
                  {{ tpl.category }}
                </span>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">
                {{ tpl.description }}
              </p>

              <!-- Palette Swatches -->
              <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-1.5">
                  <span class="w-4 h-4 rounded-full border border-slate-300 shadow-inner" :style="{ backgroundColor: tpl.uiConfig.colors.background }" />
                  <span class="w-4 h-4 rounded-full border border-slate-300 shadow-inner" :style="{ backgroundColor: tpl.uiConfig.colors.primary }" />
                  <span class="w-4 h-4 rounded-full border border-slate-300 shadow-inner" :style="{ backgroundColor: tpl.uiConfig.colors.accent }" />
                </div>
                <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                  Ready to Use
                </span>
              </div>

              <!-- CTA Row -->
              <div class="grid grid-cols-2 gap-2.5">
                <button
                  type="button"
                  class="py-2.5 px-3 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 transition"
                  @click="previewTemplate = tpl"
                >
                  Live Preview
                </button>
                <button
                  type="button"
                  class="py-2.5 px-3 rounded-xl text-xs font-bold text-white shadow-sm hover:opacity-95 transition"
                  :style="{ backgroundColor: tpl.uiConfig.colors.primary }"
                  @click="useTemplate(tpl)"
                >
                  Use Template &rarr;
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Interactive Live Mobile Preview Modal -->
    <div
      v-if="previewTemplate"
      class="fixed inset-0 z-50 bg-slate-950/65 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="previewTemplate = null"
    >
      <div class="w-full max-w-md my-auto">
        <div class="flex items-center justify-between text-white mb-3 px-1">
          <div>
            <div class="text-sm font-extrabold">{{ previewTemplate.name }}</div>
            <div class="text-xs text-slate-300">{{ previewTemplate.category }} &bull; Interactive Mobile Preview</div>
          </div>
          <div class="flex items-center gap-2">
            <button
              type="button"
              class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-amber-500 text-slate-950 hover:bg-amber-400"
              @click="useTemplate(previewTemplate)"
            >
              Use Template
            </button>
            <button
              type="button"
              class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold"
              @click="previewTemplate = null"
            >
              &times;
            </button>
          </div>
        </div>

        <div class="max-h-[82vh] overflow-y-auto rounded-[28px]">
          <div
            v-if="previewTemplate.uiConfig.customHtmlUrl"
            class="rounded-[28px] border-[6px] border-slate-900 overflow-hidden bg-slate-950 shadow-2xl"
          >
            <iframe
              :src="`${previewTemplate.uiConfig.customHtmlUrl}?guest=${encodeURIComponent('លោក សុខ ដារ៉ា')}&host=${encodeURIComponent('Sokha & Dara')}&venue=${encodeURIComponent('Grand Ballroom, Koh Pich')}&date=${encodeURIComponent('27 DECEMBER 2026')}&isoDate=2026-12-27T17:00`"
              class="w-full h-[76vh] border-0"
              title="Luxury Template Live Preview"
            />
          </div>
          <InvitationCardRenderer v-else :config="previewTemplate.uiConfig" :compact="true" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { InvitationTemplate } from '~/types/invitation'

useHead({ title: 'DG Invitation — 3D Digital Invitation Templates' })

const { user, fetchUser } = useAuth()
await fetchUser()

const { data, pending } = await useFetch<{ templates: InvitationTemplate[] }>('/api/templates')
const templates = computed(() => data.value?.templates || [])

const selectedCategory = ref('All')
const templateSearch = ref('')
const previewTemplate = ref<InvitationTemplate | null>(null)

function shortCardLabel(text: string): string {
  if (!text) return ''
  return text.split('•')[0]?.trim() || text
}

function coverBadgeLabel(effect?: string): string {
  if (effect === '3d-door') return '3D Door Reveal'
  if (effect === 'curtain-ribbon') return 'Silk Curtain'
  if (effect === 'book-flip') return '3D Book Flip'
  if (effect === 'envelope-flap') return '3D Envelope'
  if (effect === 'wax-seal') return 'Wax Seal Arch'
  if (effect === 'photo-arch') return 'Photo Arch'
  return 'Royal Silk'
}

const categories = computed(() => {
  const set = new Set<string>(['All'])
  for (const t of templates.value) {
    if (t.category) set.add(t.category)
  }
  return Array.from(set)
})

function categoryCount(cat: string): number {
  if (cat === 'All') return templates.value.length
  return templates.value.filter(t => t.category === cat).length
}

const filteredTemplates = computed(() => {
  const q = templateSearch.value.trim().toLowerCase()
  return templates.value.filter((t) => {
    if (selectedCategory.value !== 'All' && t.category !== selectedCategory.value) return false
    if (q && !`${t.name} ${t.category} ${t.description}`.toLowerCase().includes(q)) return false
    return true
  })
})

async function useTemplate(tpl: InvitationTemplate) {
  previewTemplate.value = null
  if (!user.value) {
    await navigateTo(`/register?template=${tpl.id}`)
    return
  }
  await navigateTo(`/me?create=1&template=${tpl.id}`)
}
</script>

<style scoped>
.template-3d-scene {
  perspective: 1200px;
}

.template-3d-card {
  transform-style: preserve-3d;
  will-change: transform, box-shadow;
}

.template-3d-scene:hover .template-3d-card {
  transform: translateY(-8px) rotateX(4deg) rotateY(-3deg);
  box-shadow: 0 26px 50px -12px rgba(15, 23, 42, 0.16);
}

.floating-card {
  transform: perspective(900px) rotateY(-8deg) rotateX(4deg);
}

.template-3d-scene:hover .floating-card {
  transform: perspective(900px) rotateY(0deg) rotateX(0deg) translateZ(24px) scale(1.04);
}
</style>
