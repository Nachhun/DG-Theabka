<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Auth Guard -->
    <div v-if="!user || user.role !== 'admin'" class="bg-white rounded-3xl border border-slate-200 p-10 text-center max-w-lg mx-auto">
      <h1 class="text-xl font-extrabold text-slate-900 mb-2">Admin Access Required</h1>
      <p class="text-sm text-slate-500 mb-5">Please sign in with an administrator account to manage merchant KHQR, social login and app settings.</p>
      <NuxtLink to="/admin/login" class="inline-block px-5 py-2.5 rounded-xl bg-blue-700 text-white text-sm font-bold">
        Go to Admin Sign In
      </NuxtLink>
    </div>

    <div v-else class="space-y-6">
      <!-- Page Header -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Admin Configuration</div>
          <h1 class="text-2xl font-extrabold text-slate-900">Settings — Merchant KHQR, Social Login &amp; App Settings</h1>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <NuxtLink
            to="/admin/orders"
            class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          >
            &larr; Orders &amp; Pricing
          </NuxtLink>
          <NuxtLink
            to="/admin/templates"
            class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          >
            &larr; Template UI Studio
          </NuxtLink>
          <button
            type="button"
            :disabled="loading"
            class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 disabled:opacity-50"
            @click="refreshAll"
          >
            {{ loading ? 'Refreshing...' : 'Refresh' }}
          </button>
        </div>
      </div>

      <p v-if="toast" class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
        {{ errorMsg }}
      </p>

      <!-- ==================== SECTION 1: MERCHANT KHQR & RECEIVING BANK ACCOUNT ==================== -->
      <div class="rounded-2xl bg-white border border-teal-200 p-5 sm:p-6 shadow-xs space-y-4">
        <div>
          <h2 class="text-base font-extrabold text-slate-900">Merchant KHQR &amp; Receiving Bank Account</h2>
          <p class="text-xs text-slate-500">Upload your ABA or ACLEDA KHQR image here — customers will scan it inside the Checkout modal on /me.</p>
        </div>

        <form class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start" @submit.prevent="saveMerchant">
          <!-- Live KHQR Upload Preview -->
          <div class="md:col-span-4 flex flex-col items-center gap-3 p-4 rounded-2xl bg-teal-50/50 border border-teal-200">
            <div class="w-44 h-44 rounded-2xl bg-white border-2 border-teal-300 p-2 flex items-center justify-center overflow-hidden shadow-xs">
              <img
                v-if="merchantForm.khqrImageUrl"
                :src="merchantForm.khqrImageUrl"
                alt="Merchant KHQR"
                class="w-full h-full object-contain rounded-xl"
              />
              <div v-else class="text-center text-xs text-slate-400 px-3">
                No KHQR uploaded yet
              </div>
            </div>
            <label class="px-4 py-2 rounded-xl text-xs font-bold bg-teal-700 text-white hover:bg-teal-800 cursor-pointer shadow-xs">
              {{ uploadingKhqr ? 'Uploading...' : 'Upload ABA / ACLEDA KHQR' }}
              <input type="file" accept="image/*" class="hidden" :disabled="uploadingKhqr" @change="onUploadMerchantKhqr" />
            </label>
          </div>

          <!-- Bank Fields -->
          <div class="md:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
            <div>
              <label class="block font-bold text-slate-700 mb-1">Bank Name *</label>
              <input v-model="merchantForm.bankName" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300" placeholder="ABA Bank (KHQR)" />
            </div>
            <div>
              <label class="block font-bold text-slate-700 mb-1">Account Name *</label>
              <input v-model="merchantForm.accountName" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300" placeholder="OUK CHHUNNA" />
            </div>
            <div>
              <label class="block font-bold text-slate-700 mb-1">Account Number / Phone *</label>
              <input v-model="merchantForm.accountNumber" required class="w-full px-3 py-2.5 rounded-xl border border-slate-300" placeholder="096 590 0986" />
            </div>
            <div>
              <label class="block font-bold text-slate-700 mb-1">Telegram Contact URL</label>
              <input v-model="merchantForm.telegramContact" class="w-full px-3 py-2.5 rounded-xl border border-slate-300" placeholder="https://t.me/+855965900986" />
            </div>
            <div class="sm:col-span-2 flex justify-end pt-2">
              <button
                type="submit"
                :disabled="savingMerchant"
                class="px-6 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-sm disabled:opacity-50"
                style="background: linear-gradient(135deg, #20998b 0%, #157a6e 100%);"
              >
                {{ savingMerchant ? 'Saving...' : 'Save Merchant KHQR Settings' }}
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- ==================== SECTION 2: GOOGLE & TELEGRAM LOGIN SETTINGS ==================== -->
      <div class="rounded-2xl bg-white border border-blue-200/80 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h2 class="text-base font-extrabold text-slate-900">Google &amp; Telegram Login Settings</h2>
            <p class="text-xs text-slate-500">Configure 1-click Google Sign-In and Telegram Login directly from Admin (no .env editing needed).</p>
          </div>
          <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase">
            <span
              class="px-2.5 py-1 rounded-full"
              :class="socialForm.googleClientId ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
            >
              Google: {{ socialForm.googleClientId ? 'Active' : 'Off' }}
            </span>
            <span
              class="px-2.5 py-1 rounded-full"
              :class="socialForm.telegramBotUsername && socialHasToken ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
            >
              Telegram: {{ socialForm.telegramBotUsername && socialHasToken ? 'Active' : 'Off' }}
            </span>
          </div>
        </div>

        <form class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs" @submit.prevent="saveSocialAuth">
          <div class="md:col-span-2">
            <label class="block font-bold text-slate-700 mb-1">Google OAuth 2.0 Web Client ID</label>
            <input
              v-model="socialForm.googleClientId"
              placeholder="1234567890-xxxx.apps.googleusercontent.com"
              class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono text-xs"
            />
          </div>
          <p class="md:col-span-2 text-[11px] leading-relaxed text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2">
            <strong>Telegram tip:</strong> before the Telegram button can open a login popup, open a chat with <code class="font-mono">@BotFather</code>, send <code class="font-mono">/setdomain</code>, select this bot, then enter your public <strong>HTTPS</strong> domain (for example <code class="font-mono">dgtheabka.com</code>). Telegram does not accept <code class="font-mono">localhost</code> or raw IP addresses, so the widget shows "Bot domain invalid" on localhost until the domain is set and the app is served over HTTPS.
          </p>
          <div>
            <label class="block font-bold text-slate-700 mb-1">Telegram Bot Username (from @BotFather)</label>
            <input
              v-model="socialForm.telegramBotUsername"
              placeholder="dg_theabka_bot"
              class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono text-xs"
            />
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">
              Telegram Bot Token
              <span v-if="socialHasToken" class="ml-1 text-emerald-700 font-semibold">(Saved in DB — leave blank to keep)</span>
            </label>
            <input
              v-model="socialForm.telegramBotToken"
              type="password"
              autocomplete="off"
              placeholder="123456789:AAF..."
              class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono text-xs"
            />
          </div>
          <div class="md:col-span-2 flex justify-end pt-1">
            <button
              type="submit"
              :disabled="savingSocial"
              class="px-6 py-2.5 rounded-xl text-xs font-extrabold bg-blue-700 text-white hover:bg-blue-800 shadow-sm disabled:opacity-50"
            >
              {{ savingSocial ? 'Saving...' : 'Save Google & Telegram Settings' }}
            </button>
          </div>
        </form>
      </div>

      <!-- ==================== SECTION 3: APP SETTINGS (GENERIC KEY/VALUE CRUD) ==================== -->
      <div class="rounded-2xl bg-white border border-amber-200 p-5 sm:p-6 shadow-xs space-y-4">
        <div>
          <h2 class="text-base font-extrabold text-slate-900">App Settings (app_settings table)</h2>
          <p class="text-xs text-slate-500">
            Generic key/value configuration stored in MySQL. Rows such as <code class="font-mono">merchant_*</code>,
            <code class="font-mono">google_client_id</code> and <code class="font-mono">telegram_bot_*</code> drive the
            sections above and the site config — editing them here is equivalent to using the forms above.
          </p>
        </div>

        <!-- Add-new Row -->
        <form class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start text-xs rounded-xl bg-amber-50/60 border border-amber-200 p-4" @submit.prevent="createSetting">
          <div class="md:col-span-4">
            <label class="block font-bold text-slate-700 mb-1">Key *</label>
            <input
              v-model="newSetting.key"
              required
              pattern="^[a-z0-9][a-z0-9_.-]*$"
              maxlength="80"
              placeholder="e.g. site_title"
              class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono text-xs"
            />
          </div>
          <div class="md:col-span-5">
            <label class="block font-bold text-slate-700 mb-1">Value</label>
            <textarea
              v-model="newSetting.value"
              rows="1"
              placeholder="Optional value"
              class="w-full px-3 py-2.5 rounded-xl border border-slate-300 font-mono text-xs resize-y"
            />
          </div>
          <div class="md:col-span-3 flex md:justify-end md:items-end pt-2 md:pt-0">
            <button
              type="submit"
              :disabled="savingSetting"
              class="w-full md:w-auto px-6 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-sm disabled:opacity-50"
              style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
            >
              {{ savingSetting ? 'Saving...' : '+ Add Setting' }}
            </button>
          </div>
        </form>

        <!-- Settings Table -->
        <div v-if="loadingSettings" class="px-4 py-8 text-center text-xs font-semibold text-slate-500">
          Loading app settings...
        </div>

        <div v-else-if="settings.length === 0" class="rounded-xl bg-slate-50 border border-dashed border-slate-300 px-5 py-10 text-center">
          <div class="text-sm font-bold text-slate-700 mb-1">No app_settings rows yet</div>
          <p class="text-xs text-slate-500">
            Custom settings saved here are available to the backend through <code class="font-mono">AppSetting::getValue()</code>.
          </p>
        </div>

        <div v-else class="overflow-x-auto rounded-xl border border-slate-200">
          <table class="min-w-full divide-y divide-slate-200 text-xs">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left font-extrabold uppercase tracking-wider text-slate-500">Key</th>
                <th class="px-4 py-3 text-left font-extrabold uppercase tracking-wider text-slate-500">Value</th>
                <th class="px-4 py-3 text-right font-extrabold uppercase tracking-wider text-slate-500">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
              <tr v-for="row in settings" :key="row.id" class="hover:bg-slate-50/70">
                <!-- Edit Mode -->
                <template v-if="editingId === row.id">
                  <td class="px-4 py-3">
                    <input
                      v-model="editForm.key"
                      required
                      pattern="^[a-z0-9][a-z0-9_.-]*$"
                      maxlength="80"
                      class="w-full min-w-[160px] px-3 py-2 rounded-lg border border-slate-300 font-mono text-xs"
                    />
                  </td>
                  <td class="px-4 py-3">
                    <textarea
                      v-model="editForm.value"
                      rows="1"
                      class="w-full min-w-[220px] px-3 py-2 rounded-lg border border-slate-300 font-mono text-xs resize-y"
                    />
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex items-center justify-end gap-2">
                      <button
                        type="button"
                        :disabled="savingSetting"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50"
                        @click="saveEdit(row)"
                      >
                        Save
                      </button>
                      <button
                        type="button"
                        :disabled="savingSetting"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 disabled:opacity-50"
                        @click="cancelEdit"
                      >
                        Cancel
                      </button>
                    </div>
                  </td>
                </template>

                <!-- View Mode -->
                <template v-else>
                  <td class="px-4 py-3 font-mono font-bold text-slate-800 break-all">
                    {{ row.key }}
                  </td>
                  <td class="px-4 py-3 font-mono text-slate-600 break-all">
                    <span v-if="row.value === null || row.value === undefined || row.value === ''" class="italic text-slate-400">
                      (empty)
                    </span>
                    <span v-else :title="row.value">{{ truncateValue(row.value) }}</span>
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex items-center justify-end gap-2">
                      <button
                        type="button"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-100"
                        @click="startEdit(row)"
                      >
                        Edit
                      </button>
                      <button
                        type="button"
                        :disabled="deleteBusyId === row.id"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 disabled:opacity-50"
                        @click="deleteSetting(row)"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </template>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
interface AppSettingRow {
  id: number
  key: string
  value: string | null
  updatedAt?: string
}

const { user, fetchUser } = useAuth()
useHead({ title: 'Admin Settings — DG.Theabka' })
await fetchUser()

const loading = ref(false)
const toast = ref('')
const errorMsg = ref('')

// Section 1: Merchant KHQR Settings State
const uploadingKhqr = ref(false)
const savingMerchant = ref(false)
const merchantForm = reactive({
  bankName: '',
  accountName: '',
  accountNumber: '',
  khqrImageUrl: '',
  telegramContact: ''
})

// Section 2: Google & Telegram OAuth Settings State
const savingSocial = ref(false)
const socialHasToken = ref(false)
const socialForm = reactive({
  googleClientId: '',
  telegramBotUsername: '',
  telegramBotToken: ''
})

// Section 3: App Settings CRUD State
const settings = ref<AppSettingRow[]>([])
const loadingSettings = ref(false)
const savingSetting = ref(false)
const deleteBusyId = ref<number | null>(null)
const editingId = ref<number | null>(null)
const newSetting = reactive({ key: '', value: '' })
const editForm = reactive({ key: '', value: '' })

async function loadMerchant() {
  if (!user.value || user.value.role !== 'admin') return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{ merchant: any }>('/api/admin/plans', { headers })
    if (res.merchant) {
      merchantForm.bankName = res.merchant.bankName || ''
      merchantForm.accountName = res.merchant.accountName || ''
      merchantForm.accountNumber = res.merchant.accountNumber || ''
      merchantForm.khqrImageUrl = res.merchant.khqrImageUrl || ''
      merchantForm.telegramContact = res.merchant.telegramContact || ''
    }
  } catch {
    // Non-blocking
  }
}

async function loadSocialAuth() {
  if (!user.value || user.value.role !== 'admin') return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{ googleClientId: string; telegramBotUsername: string; hasTelegramBotToken: boolean }>('/api/admin/social-auth', { headers })
    socialForm.googleClientId = res.googleClientId || ''
    socialForm.telegramBotUsername = res.telegramBotUsername || ''
    socialHasToken.value = !!res.hasTelegramBotToken
    socialForm.telegramBotToken = ''
  } catch {
    // Non-blocking
  }
}

async function loadSettings() {
  if (!user.value || user.value.role !== 'admin') return
  loadingSettings.value = true
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{ settings: AppSettingRow[] }>('/api/admin/settings', { headers })
    settings.value = res.settings || []
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to load app settings.'
  } finally {
    loadingSettings.value = false
  }
}

async function refreshAll() {
  loading.value = true
  errorMsg.value = ''
  try {
    await Promise.all([loadMerchant(), loadSocialAuth(), loadSettings()])
  } finally {
    loading.value = false
  }
}

async function onUploadMerchantKhqr(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploadingKhqr.value = true
  errorMsg.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    const res = await $fetch<{ url: string }>('/api/upload', { method: 'POST', body: fd })
    merchantForm.khqrImageUrl = res.url
    toast.value = 'KHQR image uploaded! Click "Save Merchant KHQR Settings" to publish.'
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to upload KHQR image.'
  } finally {
    uploadingKhqr.value = false
    input.value = ''
  }
}

async function saveMerchant() {
  if (savingMerchant.value) return
  savingMerchant.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch('/api/admin/merchant-settings', {
      method: 'PUT',
      body: { ...merchantForm }
    })
    toast.value = 'Merchant KHQR & bank receiving details saved!'
    await loadMerchant()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to save merchant settings.'
  } finally {
    savingMerchant.value = false
  }
}

async function saveSocialAuth() {
  if (savingSocial.value) return
  savingSocial.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    const res = await $fetch<{ settings: { googleClientId: string; telegramBotUsername: string; hasTelegramBotToken: boolean } }>('/api/admin/social-auth', {
      method: 'PUT',
      body: {
        googleClientId: socialForm.googleClientId.trim(),
        telegramBotUsername: socialForm.telegramBotUsername.trim(),
        ...(socialForm.telegramBotToken.trim() ? { telegramBotToken: socialForm.telegramBotToken.trim() } : {})
      }
    })
    socialHasToken.value = !!res?.settings?.hasTelegramBotToken
    socialForm.telegramBotToken = ''
    toast.value = 'Google & Telegram login settings saved to MySQL!'
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to save social login settings.'
  } finally {
    savingSocial.value = false
  }
}

async function createSetting() {
  if (savingSetting.value) return
  const key = newSetting.key.trim()
  if (!key) return
  savingSetting.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch('/api/admin/settings', {
      method: 'POST',
      body: { key, value: newSetting.value }
    })
    newSetting.key = ''
    newSetting.value = ''
    toast.value = `Saved app setting "${key}".`
    await loadSettings()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to save app setting.'
  } finally {
    savingSetting.value = false
  }
}

function startEdit(row: AppSettingRow) {
  editingId.value = row.id
  editForm.key = row.key
  editForm.value = row.value ?? ''
}

function cancelEdit() {
  editingId.value = null
  editForm.key = ''
  editForm.value = ''
}

async function saveEdit(row: AppSettingRow) {
  if (savingSetting.value) return
  const key = editForm.key.trim()
  if (!key) return
  savingSetting.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/settings/${row.id}`, {
      method: 'PUT',
      body: { key, value: editForm.value }
    })
    editingId.value = null
    toast.value = `Updated app setting "${key}".`
    await loadSettings()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to update app setting.'
  } finally {
    savingSetting.value = false
  }
}

async function deleteSetting(row: AppSettingRow) {
  if (!confirm(`Delete app setting "${row.key}"?`)) return
  deleteBusyId.value = row.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/settings/${row.id}`, { method: 'DELETE' })
    if (editingId.value === row.id) cancelEdit()
    toast.value = `Deleted app setting "${row.key}".`
    await loadSettings()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to delete app setting.'
  } finally {
    deleteBusyId.value = null
  }
}

function truncateValue(value: string | null) {
  const text = String(value)
  return text.length > 80 ? `${text.slice(0, 80)}…` : text
}

await refreshAll()
</script>
