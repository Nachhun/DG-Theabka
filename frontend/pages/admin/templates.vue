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

        <!-- Middle: Template UI Editor Form -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
          <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="font-extrabold text-slate-900">
              {{ editingId ? 'Edit UI Template' : 'Create UI Template' }}
            </h2>
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
              <input v-model="form.isActive" type="checkbox" class="rounded text-blue-700" />
              Published
            </label>
          </div>

          <form class="space-y-3.5" @submit.prevent="saveTemplate">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Template Name</label>
              <input v-model="form.name" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Category</label>
                <select v-model="form.category" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                  <option v-for="cat in categoryOptions" :key="cat" :value="cat">{{ cat }}</option>
                </select>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Base Layout</label>
                <select v-model="form.layoutKey" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                  <option value="khmer-royal">Khmer Royal</option>
                  <option value="modern-minimal">Modern Minimal</option>
                  <option value="romantic-floral">Romantic Floral</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Theme Style &amp; Opening Animation</label>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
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
                <select v-model="form.uiConfig.coverEffect" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                  <option value="standard">Royal Silk Cover</option>
                  <option value="3d-door">3D Double Palace Doors</option>
                  <option value="curtain-ribbon">Silk Curtain &amp; Ribbon</option>
                  <option value="book-flip">3D Book-Flip Folio</option>
                  <option value="envelope-flap">3D Envelope Flap</option>
                  <option value="wax-seal">Wax Seal Photo Arch</option>
                  <option value="photo-arch">Tall Photo Arch</option>
                </select>
                <select v-model="form.uiConfig.galleryStyle" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                  <option value="orbit-3d">Gallery: 3D Orbiting Photo Ring</option>
                  <option value="ornate-frame">Gallery: Ornate Gold Frame</option>
                  <option value="polaroid-tape">Gallery: Polaroid Washi Tape</option>
                  <option value="masonry-arch">Gallery: Arched Portraits</option>
                  <option value="editorial-grid">Gallery: Editorial Grid</option>
                </select>
                <select v-model="form.uiConfig.particleEffect" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                  <option value="gold-petals">Effect: Gold Petals (❖)</option>
                  <option value="hearts">Effect: Floating Hearts (♥)</option>
                  <option value="sakura">Effect: Sakura Petals (✿)</option>
                  <option value="sparkles">Effect: Gold Sparkles (✦)</option>
                  <option value="none">Effect: None</option>
                </select>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
              <textarea v-model="form.description" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm resize-y" />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Cover Badge Text (Khmer / EN)</label>
              <input v-model="form.uiConfig.coverBadgeText" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Open Button Text</label>
              <input v-model="form.uiConfig.ctaButtonText" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
            </div>

            <!-- Custom Full HTML Suite & Thumbnail (for Luxury Templates like Royal Burgundy) -->
            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200/80 space-y-2.5">
              <div class="text-[11px] font-extrabold uppercase tracking-wider text-amber-900">
                Full HTML Suite &amp; 3D Card Cover (Optional)
              </div>
              <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                  <label class="block text-[11px] font-bold text-slate-700">Custom HTML Template Path</label>
                  <label class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer shrink-0">
                    {{ uploadingZip ? 'Extracting ZIP...' : '+ Upload .zip Bundle' }}
                    <input type="file" accept=".zip,application/zip" :disabled="uploadingZip" class="hidden" @change="onUploadTemplateZip" />
                  </label>
                </div>
                <input
                  v-model="form.uiConfig.customHtmlUrl"
                  placeholder="/templates/royal-burgundy/index.html"
                  class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-mono"
                />
              </div>
              <div>
                <label class="block text-[11px] font-bold text-slate-700 mb-1">3D Card Thumbnail (Upload or URL)</label>
                <div class="flex gap-1.5">
                  <input
                    v-model="form.uiConfig.thumbnailUrl"
                    placeholder="/templates/royal-burgundy/assets/img/hero_couple.webp"
                    class="flex-1 min-w-0 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs"
                  />
                  <label class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-amber-600 text-white hover:bg-amber-700 cursor-pointer shrink-0">
                    {{ uploadingThumb ? '...' : 'Upload' }}
                    <input type="file" accept="image/*" :disabled="uploadingThumb" class="hidden" @change="onUploadThumb" />
                  </label>
                </div>
              </div>
              <div class="rounded-lg bg-white/80 border border-amber-200 px-2.5 py-2 text-[11px] text-slate-600 space-y-1">
                <div class="font-bold text-amber-900">Auto Photo &amp; Data Replacement Bridge:</div>
                <p>Add <code class="px-1 py-0.5 rounded bg-slate-100 text-slate-800">&lt;script src="/templates/dg-bridge.js"&gt;&lt;/script&gt;</code> before <code class="px-1 py-0.5 rounded bg-slate-100">&lt;/body&gt;</code> in any custom HTML template to auto-replace couple names, parents, venue, RSVP, and uploaded photos.</p>
              </div>
            </div>

            <!-- Color Pickers -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-2">Theme Colors (uiConfig)</label>
              <div class="grid grid-cols-5 gap-2">
                <label class="text-center text-[10px] font-bold text-slate-500">
                  <input v-model="form.uiConfig.colors.background" type="color" class="w-full h-9 rounded-lg cursor-pointer" />
                  BG
                </label>
                <label class="text-center text-[10px] font-bold text-slate-500">
                  <input v-model="form.uiConfig.colors.surface" type="color" class="w-full h-9 rounded-lg cursor-pointer" />
                  Card
                </label>
                <label class="text-center text-[10px] font-bold text-slate-500">
                  <input v-model="form.uiConfig.colors.primary" type="color" class="w-full h-9 rounded-lg cursor-pointer" />
                  Primary
                </label>
                <label class="text-center text-[10px] font-bold text-slate-500">
                  <input v-model="form.uiConfig.colors.accent" type="color" class="w-full h-9 rounded-lg cursor-pointer" />
                  Accent
                </label>
                <label class="text-center text-[10px] font-bold text-slate-500">
                  <input v-model="form.uiConfig.colors.text" type="color" class="w-full h-9 rounded-lg cursor-pointer" />
                  Text
                </label>
              </div>
            </div>

            <!-- Fonts -->
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Heading Font</label>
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
                <label class="block text-xs font-bold text-slate-700 mb-1">Body Font</label>
                <select v-model="form.uiConfig.fonts.body" class="w-full px-2.5 py-2 rounded-xl border border-slate-300 text-xs">
                  <option>Kantumruy Pro</option>
                  <option>Battambang</option>
                  <option>Noto Sans Khmer</option>
                  <option>Plus Jakarta Sans</option>
                </select>
              </div>
            </div>

            <!-- Section Toggles -->
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1.5">Enabled Sections</label>
              <div class="flex flex-wrap gap-3 text-xs font-semibold text-slate-700">
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.envelopeIntro" type="checkbox" /> Envelope</label>
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.countdown" type="checkbox" /> Countdown</label>
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.schedule" type="checkbox" /> Schedule</label>
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.googleMap" type="checkbox" /> Map</label>
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.khqrGift" type="checkbox" /> KHQR Gift</label>
                <label class="inline-flex items-center gap-1.5"><input v-model="form.uiConfig.sections.rsvp" type="checkbox" /> RSVP</label>
              </div>
            </div>

            <button
              type="submit"
              :disabled="saving"
              class="w-full py-2.5 rounded-xl font-bold text-sm bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50"
            >
              {{ saving ? 'Saving...' : (editingId ? 'Update Template UI' : 'Create Template UI') }}
            </button>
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
const loadingTemplates = ref(false)
const deletingId = ref<string | null>(null)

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
