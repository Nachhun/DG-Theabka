<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <div v-if="!user || user.role !== 'admin'" class="bg-amber-50 border border-amber-200 rounded-2xl p-6 text-center">
      <h2 class="text-lg font-bold text-amber-900 mb-2">Admin Access Required</h2>
      <p class="text-sm text-amber-800 mb-4">Please sign in through the restricted Administrator Portal to manage Invitation UI Templates.</p>
      <NuxtLink to="/admin/login" class="inline-block px-5 py-2.5 rounded-xl font-bold text-sm bg-amber-600 text-white hover:bg-amber-700">
        Go to Admin Sign In
      </NuxtLink>
    </div>

    <template v-else>
      <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Admin Panel</span>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Invitation UI Templates CRUD</h1>
        </div>
        <button
          type="button"
          class="px-5 py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 shadow-sm"
          @click="startCreate"
        >
          + New UI Template
        </button>
      </div>

      <!-- Platform KPI Strip from /api/admin/stats -->
      <div v-if="stats" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">Users</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.totalUsers }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">Active Templates</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ stats.activeTemplates }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">Events</div>
          <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ stats.totalEvents }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">Invited Guests</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.totalGuests }}</div>
          <div class="text-[11px] font-semibold text-slate-400 mt-0.5">{{ stats.sentGuests || 0 }} sent</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">RSVPs</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ stats.totalRsvps }}</div>
          <div class="text-[11px] font-semibold text-emerald-700/80 mt-0.5">{{ stats.rsvpRate || 0 }}% response</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold text-slate-500 uppercase">Checked In</div>
          <div class="text-2xl font-extrabold text-indigo-700 mt-1">{{ stats.checkedInGuests || 0 }}</div>
        </div>
      </div>

      <p v-if="toast" class="mb-4 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="mb-4 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
        {{ errorMsg }}
      </p>

      <div class="grid lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Templates List -->
        <div class="lg:col-span-4 space-y-3">
          <div class="flex items-center gap-2">
            <input
              v-model="adminTemplateSearch"
              type="search"
              :placeholder="`Search ${templates.length} templates...`"
              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
          </div>
          <div class="space-y-3 max-h-[760px] overflow-y-auto pr-1">
          <div v-if="loadingTemplates && !templates.length" class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-500">
            Loading templates...
          </div>
          <div v-else-if="!filteredAdminTemplates.length" class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-xs text-slate-500">
            No templates match your search.
          </div>
          <div
            v-for="tpl in filteredAdminTemplates"
            :key="tpl.id"
            class="bg-white rounded-2xl border p-4 transition cursor-pointer"
            :class="editingId === tpl.id ? 'border-blue-600 ring-2 ring-blue-100' : 'border-slate-200 hover:border-slate-300'"
            @click="selectTemplate(tpl)"
          >
            <div class="flex items-start justify-between gap-2 mb-2">
              <div>
                <div class="flex items-center gap-1.5 flex-wrap">
                  <h3 class="font-bold text-slate-900">{{ tpl.name }}</h3>
                  <span v-if="tpl.uiConfig.customHtmlUrl" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                    Full Suite
                  </span>
                </div>
                <div class="text-xs text-slate-500">{{ tpl.category }} &bull; {{ tpl.eventsCount || 0 }} event(s)</div>
              </div>
              <span
                class="px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                :class="tpl.isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600'"
              >
                {{ tpl.isActive ? 'Published' : 'Draft' }}
              </span>
            </div>

            <div class="flex items-center justify-between mt-3">
              <div class="flex items-center gap-1.5">
                <span class="w-4 h-4 rounded-full border border-slate-300" :style="{ backgroundColor: tpl.uiConfig.colors.background }" />
                <span class="w-4 h-4 rounded-full border border-slate-300" :style="{ backgroundColor: tpl.uiConfig.colors.primary }" />
                <span class="w-4 h-4 rounded-full border border-slate-300" :style="{ backgroundColor: tpl.uiConfig.colors.accent }" />
              </div>
              <div class="flex items-center gap-3">
                <button
                  type="button"
                  class="text-xs font-bold text-blue-700 hover:underline"
                  @click.stop="duplicateTemplate(tpl)"
                >
                  Duplicate
                </button>
                <button
                  type="button"
                  :disabled="deletingId === tpl.id"
                  class="text-xs font-bold text-red-600 hover:underline disabled:opacity-50"
                  @click.stop="deleteTemplate(tpl)"
                >
                  {{ deletingId === tpl.id ? 'Deleting...' : 'Delete' }}
                </button>
              </div>
            </div>
          </div>
          </div>
        </div>

        <!-- Middle: Easy 3-Tab Template Editor Form -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between space-y-4">
          <div class="space-y-3">
            <!-- Header + Published Switch -->
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
              <div>
                <h2 class="font-extrabold text-slate-900">
                  {{ editingId ? 'Edit Template' : 'New Template' }}
                </h2>
                <p class="text-[11px] text-slate-500">Pick a preset or fill in 3 quick tabs</p>
              </div>
              <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 cursor-pointer">
                <input v-model="form.isActive" type="checkbox" class="rounded text-emerald-600" />
                Published
              </label>
            </div>

            <!-- 1-Click Style Presets -->
            <div class="space-y-1.5">
              <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                1-Click Style Presets
              </div>
              <div class="flex flex-wrap gap-1.5">
                <button
                  v-for="preset in quickPresets"
                  :key="preset.key"
                  type="button"
                  class="px-2.5 py-1 rounded-full text-[11px] font-bold border border-slate-200 bg-slate-50 text-slate-700 hover:border-amber-400 hover:bg-amber-50 hover:text-amber-900 transition"
                  @click="applyPreset(preset.key)"
                >
                  {{ preset.label }}
                </button>
              </div>
            </div>

            <!-- Clean 3-Tab Switcher -->
            <div class="grid grid-cols-3 gap-1 p-1 rounded-xl bg-slate-100 text-xs font-bold">
              <button
                type="button"
                class="py-2 rounded-lg transition"
                :class="editorTab === 'basic' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                @click="editorTab = 'basic'"
              >
                1. Basic
              </button>
              <button
                type="button"
                class="py-2 rounded-lg transition"
                :class="editorTab === 'design' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                @click="editorTab = 'design'"
              >
                2. Design
              </button>
              <button
                type="button"
                class="py-2 rounded-lg transition"
                :class="editorTab === 'advanced' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-500 hover:text-slate-800'"
                @click="editorTab = 'advanced'"
              >
                3. .ZIP &amp; More
              </button>
            </div>
          </div>

          <form class="space-y-4 flex-1 flex flex-col justify-between" @submit.prevent="saveTemplate">
            <!-- TAB 1: BASIC INFO & COVER PHOTO -->
            <div v-if="editorTab === 'basic'" class="space-y-3.5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Template Name *</label>
                <input
                  v-model="form.name"
                  required
                  placeholder="e.g. Royal Angkor Gold 3D"
                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none"
                />
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
                <select v-model="form.category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                  <option v-for="cat in categoryOptions" :key="cat" :value="cat">{{ cat }}</option>
                </select>
              </div>

              <!-- Visual Cover Photo Uploader -->
              <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs font-bold text-slate-700">Cover Photo</span>
                  <label class="px-3 py-1.5 rounded-xl text-[11px] font-extrabold bg-amber-600 text-white hover:bg-amber-700 cursor-pointer shadow-xs shrink-0">
                    {{ uploadingThumb ? 'Uploading...' : '+ Upload Photo' }}
                    <input type="file" accept="image/*" :disabled="uploadingThumb" class="hidden" @change="onUploadThumb" />
                  </label>
                </div>
                <div class="flex items-center gap-3">
                  <div class="w-16 h-20 rounded-xl overflow-hidden bg-white border border-slate-200 shrink-0 flex items-center justify-center">
                    <img
                      v-if="form.uiConfig.thumbnailUrl"
                      :src="form.uiConfig.thumbnailUrl"
                      alt="Cover Preview"
                      class="w-full h-full object-cover"
                    />
                    <span v-else class="text-[10px] text-slate-400 text-center px-1">No photo</span>
                  </div>
                  <input
                    v-model="form.uiConfig.thumbnailUrl"
                    placeholder="/templates/ba-vanpich-hatha/ba-01.webp"
                    class="flex-1 min-w-0 px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs"
                  />
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Short Description</label>
                <textarea
                  v-model="form.description"
                  rows="2"
                  placeholder="Short description shown on template card..."
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm resize-y"
                />
              </div>
            </div>

            <!-- TAB 2: STYLE, COLORS & TEXT -->
            <div v-else-if="editorTab === 'design'" class="space-y-3.5">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Theme Style</label>
                  <select v-model="form.uiConfig.themeStyle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    <option value="crimson">Khmer Crimson Silk</option>
                    <option value="wine">Royal Wine Velvet</option>
                    <option value="royal-emerald">Angkor Emerald Gold</option>
                    <option value="ivory">Royal Ivory Gold</option>
                    <option value="ivory-rose-gold">Ivory Rose-Gold</option>
                    <option value="leaf">Botanical Garden Leaf</option>
                    <option value="pastel">Soft Pastel Silk</option>
                    <option value="ocean-curtain-ribbon">Ocean Curtain Azure</option>
                    <option value="turquoise-lovebird">Turquoise Lovebird Classic</option>
                    <option value="midnight-gala">Midnight Gold Gala</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Opening Animation</label>
                  <select v-model="form.uiConfig.coverEffect" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    <option value="standard">Royal Silk Cover</option>
                    <option value="3d-door">3D Double Palace Doors</option>
                    <option value="curtain-ribbon">Silk Curtain &amp; Ribbon</option>
                    <option value="book-flip">3D Book-Flip Folio</option>
                    <option value="envelope-flap">3D Envelope Flap</option>
                    <option value="wax-seal">Wax Seal Photo Arch</option>
                    <option value="photo-arch">Tall Photo Arch</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Photo Gallery Style</label>
                  <select v-model="form.uiConfig.galleryStyle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    <option value="polaroid-tape">Gold-Taped Polaroid</option>
                    <option value="orbit-3d">3D Orbiting Photo Ring</option>
                    <option value="ornate-frame">Ornate Gold Frame</option>
                    <option value="masonry-arch">Arched Portraits</option>
                    <option value="editorial-grid">Editorial Grid</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Floating Effect</label>
                  <select v-model="form.uiConfig.particleEffect" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    <option value="gold-petals">Gold Petals</option>
                    <option value="hearts">Floating Hearts</option>
                    <option value="sakura">Sakura Petals</option>
                    <option value="sparkles">Gold Sparkles</option>
                    <option value="none">None</option>
                  </select>
                </div>
              </div>

              <!-- Color Swatches -->
              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1.5">Colors</label>
                <div class="grid grid-cols-5 gap-2">
                  <label class="text-center text-[10px] font-bold text-slate-500">
                    <input v-model="form.uiConfig.colors.background" type="color" class="w-full h-8 rounded-lg cursor-pointer" />
                    BG
                  </label>
                  <label class="text-center text-[10px] font-bold text-slate-500">
                    <input v-model="form.uiConfig.colors.surface" type="color" class="w-full h-8 rounded-lg cursor-pointer" />
                    Card
                  </label>
                  <label class="text-center text-[10px] font-bold text-slate-500">
                    <input v-model="form.uiConfig.colors.primary" type="color" class="w-full h-8 rounded-lg cursor-pointer" />
                    Gold
                  </label>
                  <label class="text-center text-[10px] font-bold text-slate-500">
                    <input v-model="form.uiConfig.colors.accent" type="color" class="w-full h-8 rounded-lg cursor-pointer" />
                    Accent
                  </label>
                  <label class="text-center text-[10px] font-bold text-slate-500">
                    <input v-model="form.uiConfig.colors.text" type="color" class="w-full h-8 rounded-lg cursor-pointer" />
                    Text
                  </label>
                </div>
              </div>

              <div class="grid grid-cols-2 gap-2.5">
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Heading Font</label>
                  <select v-model="form.uiConfig.fonts.heading" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs">
                    <option>Moul</option>
                    <option>Moulpali</option>
                    <option>Noto Serif Khmer</option>
                    <option>Great Vibes</option>
                    <option>Alex Brush</option>
                    <option>Cormorant Garamond</option>
                    <option>Playfair Display</option>
                    <option>Plus Jakarta Sans</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Body Font</label>
                  <select v-model="form.uiConfig.fonts.body" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs">
                    <option>Kantumruy Pro</option>
                    <option>Battambang</option>
                    <option>Noto Sans Khmer</option>
                    <option>Plus Jakarta Sans</option>
                  </select>
                </div>
              </div>

              <div class="grid grid-cols-1 gap-2.5">
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Cover Badge Text</label>
                  <input v-model="form.uiConfig.coverBadgeText" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs kh-text" />
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Open Button Text</label>
                  <input v-model="form.uiConfig.ctaButtonText" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs kh-text" />
                </div>
              </div>
            </div>

            <!-- TAB 3: .ZIP UPLOAD & SECTIONS -->
            <div v-else class="space-y-3.5">
              <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div class="text-xs font-extrabold text-amber-900">Custom HTML .ZIP Suite</div>
                  <label class="px-3 py-1.5 rounded-xl text-[11px] font-extrabold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer shrink-0">
                    {{ uploadingZip ? 'Extracting...' : '+ Upload .zip File' }}
                    <input type="file" accept=".zip,application/zip" :disabled="uploadingZip" class="hidden" @change="onUploadTemplateZip" />
                  </label>
                </div>
                <input
                  v-model="form.uiConfig.customHtmlUrl"
                  placeholder="/templates/royal-burgundy/index.html"
                  class="w-full px-2.5 py-2 rounded-xl border border-slate-300 bg-white text-xs font-mono"
                />
                <p class="text-[11px] text-slate-600 leading-relaxed">
                  Leave empty for native Vue templates, or upload a <code class="px-1 rounded bg-white">.zip</code> bundle (auto-injects <code class="px-1 rounded bg-white break-all">/templates/dg-bridge.js</code>).
                </p>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Base Layout</label>
                <select v-model="form.layoutKey" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                  <option value="khmer-royal">Khmer Royal</option>
                  <option value="modern-minimal">Modern Minimal</option>
                  <option value="romantic-floral">Romantic Floral</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Enabled Card Sections</label>
                <div class="grid grid-cols-2 gap-2 text-xs font-semibold text-slate-700">
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.envelopeIntro" type="checkbox" /> Opening Cover</label>
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.countdown" type="checkbox" /> Countdown</label>
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.schedule" type="checkbox" /> Schedule</label>
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.googleMap" type="checkbox" /> Google Map</label>
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.khqrGift" type="checkbox" /> KHQR Gift</label>
                  <label class="inline-flex items-center gap-1.5 p-2 rounded-xl bg-slate-50 border border-slate-200"><input v-model="form.uiConfig.sections.rsvp" type="checkbox" /> RSVP &amp; Wishes</label>
                </div>
              </div>
            </div>

            <!-- Always-Visible Save CTA -->
            <div class="pt-3 border-t border-slate-100">
              <button
                type="submit"
                :disabled="saving"
                class="w-full py-3 rounded-xl font-extrabold text-sm text-white shadow-md hover:brightness-110 transition disabled:opacity-50"
                style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
              >
                {{ saving ? 'Saving...' : (editingId ? 'Save Template Changes' : 'Create Template') }}
              </button>
            </div>
          </form>
        </div>

        <!-- Right: Live Mobile Preview -->
        <div class="lg:col-span-4">
          <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2 text-center">
            Live Mobile Preview ({{ form.uiConfig.customHtmlUrl ? 'Full Luxury Suite' : 'Instant Vue Reactivity' }})
          </div>
          <div
            v-if="form.uiConfig.customHtmlUrl"
            class="rounded-[28px] border-[6px] border-slate-900 overflow-hidden bg-slate-950 shadow-xl"
          >
            <iframe
              :src="`${form.uiConfig.customHtmlUrl}?guest=${encodeURIComponent('លោក សុខ ដារ៉ា')}&host=${encodeURIComponent('Sokha & Dara')}&venue=${encodeURIComponent('Grand Ballroom, Koh Pich')}&date=${encodeURIComponent('27 DECEMBER 2026')}&isoDate=2026-12-27T17:00`"
              class="w-full h-[640px] border-0 block overflow-hidden"
              title="Admin Luxury Template Live Preview"
            />
          </div>
          <InvitationCardRenderer v-else :config="form.uiConfig" :compact="true" />
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import type { InvitationTemplate, TemplateUiConfig } from '~/types/invitation'

type TemplateWithUsage = InvitationTemplate & { eventsCount?: number }
interface AdminStats {
  totalUsers: number
  totalEvents: number
  totalGuests: number
  sentGuests?: number
  checkedInGuests?: number
  activeTemplates: number
  totalRsvps: number
  rsvpRate?: number
}

const { user, fetchUser } = useAuth()
useHead({ title: 'Admin Templates — DG Invitation' })
await fetchUser()

const templates = ref<TemplateWithUsage[]>([])
const adminTemplateSearch = ref('')
const filteredAdminTemplates = computed(() => {
  const q = adminTemplateSearch.value.trim().toLowerCase()
  if (!q) return templates.value
  return templates.value.filter(t => `${t.name} ${t.category} ${t.description}`.toLowerCase().includes(q))
})
const stats = ref<AdminStats | null>(null)
const editingId = ref<string | null>(null)
const saving = ref(false)
const uploadingThumb = ref(false)
const uploadingZip = ref(false)
const toast = ref('')
const errorMsg = ref('')

function defaultUiConfig(): TemplateUiConfig {
  return {
    colors: {
      background: '#FAF6F0',
      surface: '#FFFFFF',
      primary: '#B8860B',
      accent: '#7C2D12',
      text: '#1C1917'
    },
    fonts: {
      heading: 'Noto Serif Khmer',
      body: 'Noto Sans Khmer'
    },
    ornamentStyle: 'khmer-gold',
    themeStyle: 'crimson',
    coverEffect: 'standard',
    galleryStyle: 'ornate-frame',
    particleEffect: 'gold-petals',
    coverBadgeText: 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • WEDDING INVITATION',
    ctaButtonText: 'បើកធៀបអញ្ជើញ • Open Invitation',
    customHtmlUrl: '',
    thumbnailUrl: '',
    sections: {
      envelopeIntro: true,
      countdown: true,
      schedule: true,
      googleMap: true,
      rsvp: true,
      khqrGift: true
    }
  }
}

const BASE_CATEGORIES = ['Khmer Luxury', 'Modern & Global', '3D Door Reveal', 'Wedding', 'Engagement / Birthday', 'Housewarming', 'Corporate']
const editorTab = ref<'basic' | 'design' | 'advanced'>('basic')
const loadingTemplates = ref(false)
const deletingId = ref<string | null>(null)

const quickPresets = [
  { key: 'khmer-gold', label: 'Khmer Gold 3D' },
  { key: 'turquoise', label: 'Turquoise Card' },
  { key: 'rose-envelope', label: 'Rose Envelope' },
  { key: 'minimal', label: 'Minimal Vogue' },
  { key: 'midnight-3d', label: 'Midnight 3D Orbit' }
]

function applyPreset(key: string) {
  form.uiConfig.customHtmlUrl = ''
  if (key === 'khmer-gold') {
    form.category = '3D Door Reveal'
    form.layoutKey = 'khmer-royal'
    form.uiConfig.themeStyle = 'crimson'
    form.uiConfig.coverEffect = '3d-door'
    form.uiConfig.galleryStyle = 'polaroid-tape'
    form.uiConfig.particleEffect = 'gold-petals'
    form.uiConfig.colors = { background: '#2b0912', surface: '#3b0e19', primary: '#d4af37', accent: '#691224', text: '#fff8e7' }
    form.uiConfig.fonts = { heading: 'Moul', body: 'Kantumruy Pro' }
    form.uiConfig.coverBadgeText = 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • ROYAL WEDDING'
    form.uiConfig.ctaButtonText = 'បើកទ្វារធៀបអញ្ជើញ • Open 3D Doors'
  } else if (key === 'turquoise') {
    form.category = 'Khmer Luxury'
    form.layoutKey = 'romantic-floral'
    form.uiConfig.themeStyle = 'turquoise-lovebird'
    form.uiConfig.coverEffect = 'standard'
    form.uiConfig.galleryStyle = 'polaroid-tape'
    form.uiConfig.particleEffect = 'sparkles'
    form.uiConfig.colors = { background: '#f0f9f8', surface: '#ffffff', primary: '#3ec6b6', accent: '#b88618', text: '#8d6310' }
    form.uiConfig.fonts = { heading: 'Great Vibes', body: 'Kantumruy Pro' }
    form.uiConfig.coverBadgeText = 'WEDDING DAY • សិរីមង្គលអាពាហ៍ពិពាហ៍'
    form.uiConfig.ctaButtonText = 'បើកធៀបអញ្ជើញ • Open Classic Card'
  } else if (key === 'rose-envelope') {
    form.category = 'Modern & Global'
    form.layoutKey = 'romantic-floral'
    form.uiConfig.themeStyle = 'ivory-rose-gold'
    form.uiConfig.coverEffect = 'envelope-flap'
    form.uiConfig.galleryStyle = 'polaroid-tape'
    form.uiConfig.particleEffect = 'hearts'
    form.uiConfig.colors = { background: '#fff5f7', surface: '#ffffff', primary: '#c026d3', accent: '#86198f', text: '#4a154b' }
    form.uiConfig.fonts = { heading: 'Great Vibes', body: 'Kantumruy Pro' }
    form.uiConfig.coverBadgeText = 'TOGETHER FOREVER • សិរីមង្គលអាពាហ៍ពិពាហ៍'
    form.uiConfig.ctaButtonText = 'បើកស្រោមសំបុត្រ • Open Invitation'
  } else if (key === 'minimal') {
    form.category = 'Modern & Global'
    form.layoutKey = 'modern-minimal'
    form.uiConfig.themeStyle = 'ivory'
    form.uiConfig.coverEffect = 'photo-arch'
    form.uiConfig.galleryStyle = 'polaroid-tape'
    form.uiConfig.particleEffect = 'none'
    form.uiConfig.colors = { background: '#f8fafc', surface: '#ffffff', primary: '#b88618', accent: '#1e293b', text: '#334155' }
    form.uiConfig.fonts = { heading: 'Cormorant Garamond', body: 'Kantumruy Pro' }
    form.uiConfig.coverBadgeText = 'MINIMALIST CELEBRATION'
    form.uiConfig.ctaButtonText = 'បើកធៀបអញ្ជើញ • Open Invitation'
  } else if (key === 'midnight-3d') {
    form.category = '3D Door Reveal'
    form.layoutKey = 'khmer-royal'
    form.uiConfig.themeStyle = 'midnight-gala'
    form.uiConfig.coverEffect = '3d-door'
    form.uiConfig.galleryStyle = 'orbit-3d'
    form.uiConfig.particleEffect = 'sparkles'
    form.uiConfig.colors = { background: '#0b1120', surface: '#111827', primary: '#d4af37', accent: '#1e293b', text: '#fef3c7' }
    form.uiConfig.fonts = { heading: 'Playfair Display', body: 'Kantumruy Pro' }
    form.uiConfig.coverBadgeText = 'MIDNIGHT GOLD GALA • 3D SUITE'
    form.uiConfig.ctaButtonText = 'បើកទ្វារធៀប 3D • Open 3D Suite'
  }
  toast.value = `Applied "${quickPresets.find(p => p.key === key)?.label}" preset! Check Live Preview on the right.`
}

const form = reactive({
  name: '',
  category: 'Khmer Luxury',
  layoutKey: 'khmer-royal' as InvitationTemplate['layoutKey'],
  description: '',
  isActive: true,
  uiConfig: defaultUiConfig()
})

const categoryOptions = computed(() => {
  const set = new Set<string>(BASE_CATEGORIES)
  for (const t of templates.value) {
    if (t.category) set.add(t.category)
  }
  if (form.category) set.add(form.category)
  return Array.from(set)
})

function getSsrHeaders() {
  return import.meta.server ? useRequestHeaders(['cookie']) : undefined
}

async function loadData() {
  loadingTemplates.value = true
  errorMsg.value = ''
  try {
    const headers = getSsrHeaders()
    const [tplRes, statRes] = await Promise.all([
      $fetch<{ templates: TemplateWithUsage[] }>('/api/templates?all=1', { headers }),
      $fetch<AdminStats>('/api/admin/stats', { headers })
    ])
    templates.value = tplRes.templates
    stats.value = statRes
    if (!editingId.value && templates.value.length) {
      selectTemplate(templates.value[0])
    }
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Failed to load templates or admin stats.'
  } finally {
    loadingTemplates.value = false
  }
}

function selectTemplate(tpl: TemplateWithUsage) {
  editingId.value = tpl.id
  form.name = tpl.name
  form.category = tpl.category
  form.layoutKey = tpl.layoutKey
  form.description = tpl.description
  form.isActive = tpl.isActive
  const cloned = JSON.parse(JSON.stringify(tpl.uiConfig)) as TemplateUiConfig
  if (cloned.sections.khqrGift === undefined) cloned.sections.khqrGift = true
  cloned.customHtmlUrl = cloned.customHtmlUrl || ''
  cloned.thumbnailUrl = cloned.thumbnailUrl || ''
  cloned.themeStyle = cloned.themeStyle || 'ivory'
  cloned.coverEffect = cloned.coverEffect || 'standard'
  cloned.galleryStyle = cloned.galleryStyle || 'ornate-frame'
  cloned.particleEffect = cloned.particleEffect || 'gold-petals'
  form.uiConfig = cloned
}

function duplicateTemplate(tpl: TemplateWithUsage) {
  selectTemplate(tpl)
  editingId.value = null
  form.name = `${tpl.name} Copy`
  form.isActive = false
  toast.value = `Cloned "${tpl.name}" into editor — customize and click Create UI Template.`
}

async function onUploadTemplateZip(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploadingZip.value = true
  errorMsg.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    if (form.name) fd.append('slug', form.name)
    const res = await $fetch<{ customHtmlUrl: string; thumbnailUrl: string }>('/api/templates/upload-zip', {
      method: 'POST',
      body: fd
    })
    form.uiConfig.customHtmlUrl = res.customHtmlUrl
    if (!form.uiConfig.thumbnailUrl && res.thumbnailUrl) {
      form.uiConfig.thumbnailUrl = res.thumbnailUrl
    }
    toast.value = 'HTML template ZIP extracted and wired with dg-bridge.js!'
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to upload template ZIP.'
  } finally {
    uploadingZip.value = false
    input.value = ''
  }
}

async function onUploadThumb(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploadingThumb.value = true
  errorMsg.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    const res = await $fetch<{ url: string }>('/api/upload', { method: 'POST', body: fd })
    form.uiConfig.thumbnailUrl = res.url
    toast.value = 'Thumbnail uploaded! Click Update Template UI to save.'
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Thumbnail upload failed.'
  } finally {
    uploadingThumb.value = false
    input.value = ''
  }
}

function startCreate() {
  editingId.value = null
  form.name = 'New Luxury Theme'
  form.category = 'Wedding'
  form.layoutKey = 'khmer-royal'
  form.description = 'Custom digital invitation template.'
  form.isActive = true
  form.uiConfig = defaultUiConfig()
}

async function saveTemplate() {
  saving.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    if (editingId.value) {
      await $fetch(`/api/templates/${editingId.value}`, {
        method: 'PUT',
        body: form
      })
      toast.value = 'Template UI updated successfully.'
    } else {
      const res = await $fetch<{ template: InvitationTemplate }>('/api/templates', {
        method: 'POST',
        body: form
      })
      editingId.value = res.template.id
      toast.value = 'New Template UI created successfully.'
    }
    await loadData()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to save template.'
  } finally {
    saving.value = false
  }
}

async function deleteTemplate(tpl: TemplateWithUsage) {
  if (!confirm(`Delete "${tpl.name}"? (Templates in use by active events are safely archived.)`)) return
  toast.value = ''
  errorMsg.value = ''
  try {
    const res = await $fetch<{ archived?: boolean; message?: string }>(`/api/templates/${tpl.id}`, {
      method: 'DELETE'
    })
    toast.value = res.archived ? (res.message || 'Template archived safely.') : 'Template deleted.'
    if (editingId.value === tpl.id) editingId.value = null
    await loadData()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to delete template.'
  }
}

if (user.value?.role === 'admin') {
  await loadData()
}
</script>
