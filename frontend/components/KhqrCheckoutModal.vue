<template>
  <Teleport to="body">
    <div
      v-if="open"
      class="fixed inset-0 z-50 bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="$emit('close')"
    >
      <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-amber-200/80 overflow-hidden my-6">
        <!-- Header -->
        <div
          class="px-6 py-4 flex items-center justify-between text-white"
          style="background: linear-gradient(135deg, #2c0b16 0%, #5c192d 100%);"
        >
          <div>
            <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300">
              KHQR PAYMENT &bull; UNLOCK INVITATION
            </div>
            <h3 class="text-base sm:text-lg font-extrabold font-moulpali text-amber-50">
              បង់ប្រាក់តាម KHQR ដើម្បីបើកប្រើពេញលេញ
            </h3>
          </div>
          <button
            type="button"
            class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center transition"
            @click="$emit('close')"
          >
            &times;
          </button>
        </div>

        <!-- Body -->
        <div class="p-5 sm:p-6 space-y-5 max-h-[80vh] overflow-y-auto">
          <!-- Selected Event Summary -->
          <div v-if="eventItem" class="rounded-2xl bg-amber-50/70 border border-amber-200 px-4 py-3 flex items-center justify-between gap-3">
            <div class="min-w-0">
              <div class="text-[11px] font-bold uppercase text-amber-800">Invitation Event</div>
              <div class="text-sm font-extrabold text-slate-900 truncate kh-text">{{ eventItem.title }}</div>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-white border border-amber-300 text-amber-900 shrink-0">
              /i/{{ eventItem.slug }}
            </span>
          </div>

          <!-- Step 1: Choose Package -->
          <div class="space-y-2.5">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
              1. ជ្រើសរើសកញ្ចប់ &bull; Choose Your Package
            </div>
            <div v-if="loadingPlans" class="text-xs text-slate-500 py-4 text-center">Loading packages...</div>
            <div v-else class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <button
                v-for="p in plans"
                :key="p.code"
                type="button"
                class="relative text-left rounded-2xl p-3.5 border-2 transition cursor-pointer"
                :class="selectedPlan === p.code
                  ? 'border-amber-500 bg-amber-50/70 shadow-md'
                  : 'border-slate-200 hover:border-amber-300 bg-white'"
                @click="selectedPlan = p.code"
              >
                <span
                  v-if="p.popular"
                  class="absolute -top-2.5 right-3 px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase bg-amber-500 text-white shadow"
                >
                  Popular
                </span>
                <div class="text-xs font-extrabold text-slate-900">{{ p.name }}</div>
                <div class="text-[11px] text-amber-800 font-semibold kh-text">{{ p.nameKh }}</div>
                <div class="text-2xl font-extrabold text-[#9a6c0f] my-1.5">${{ p.priceUsd.toFixed(0) }}</div>
                <ul class="space-y-1 text-[10px] text-slate-600 leading-snug">
                  <li v-for="(feat, fi) in p.features" :key="fi">&bull; {{ feat }}</li>
                </ul>
              </button>
            </div>
          </div>

          <!-- Step 2: Scan KHQR & Bank Details -->
          <div class="rounded-2xl border border-teal-200 bg-teal-50/40 p-4 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
            <div class="sm:col-span-5 flex flex-col items-center justify-center">
              <div class="w-40 h-40 rounded-2xl bg-white border-2 border-teal-300 p-2 shadow-sm flex flex-col items-center justify-center text-center">
                <img
                  v-if="merchant?.khqrImageUrl"
                  :src="merchant.khqrImageUrl"
                  alt="DG.Theabka KHQR"
                  class="w-full h-full object-contain rounded-xl"
                />
                <template v-else>
                  <div class="text-xs font-extrabold text-teal-800 tracking-wider">KHQR</div>
                  <div class="text-[10px] text-slate-500 mt-1 px-2">Scan or transfer via ABA / ACLEDA</div>
                  <div class="mt-2 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-900 font-extrabold text-xs">
                    ${{ activePlan?.priceUsd?.toFixed(2) || '19.00' }}
                  </div>
                </template>
              </div>
            </div>
            <div class="sm:col-span-7 space-y-2 text-xs">
              <div class="font-extrabold text-teal-900 uppercase tracking-wider">
                2. ស្កេនបង់ប្រាក់ &bull; Transfer Details
              </div>
              <div class="space-y-1 text-slate-700">
                <div><span class="font-bold">Bank:</span> {{ merchant?.bankName || 'ABA Bank (KHQR)' }}</div>
                <div><span class="font-bold">Account Name:</span> {{ merchant?.accountName || 'OUK CHHUNNA' }}</div>
                <div><span class="font-bold">Account / Phone:</span> {{ merchant?.accountNumber || '096 590 0986' }}</div>
                <div>
                  <span class="font-bold">Exact Amount:</span>
                  <span class="ml-1 font-extrabold text-base text-[#9a6c0f]">${{ activePlan?.priceUsd?.toFixed(2) || '19.00' }}</span>
                </div>
              </div>
              <div class="pt-1 flex flex-wrap gap-2">
                <button
                  v-for="m in ['ABA_KHQR', 'ACLEDA_KHQR', 'WING_KHQR']"
                  :key="m"
                  type="button"
                  class="px-2.5 py-1 rounded-full text-[10px] font-bold border transition"
                  :class="paymentMethod === m ? 'bg-teal-700 text-white border-teal-700' : 'bg-white text-slate-600 border-slate-200'"
                  @click="paymentMethod = m"
                >
                  {{ m.replace('_', ' ') }}
                </button>
              </div>
            </div>
          </div>

          <!-- Step 3: Upload Payment Slip Screenshot -->
          <div class="space-y-3">
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
              3. បញ្ចូលរូបវិក្កយបត្របង់ប្រាក់ &bull; Upload Bank Slip Screenshot
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Bank Slip Image *</label>
                <input
                  type="file"
                  accept="image/*"
                  :disabled="uploadingSlip || submitting"
                  class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-900 hover:file:bg-amber-200"
                  @change="onSlipFileChange"
                />
                <div v-if="uploadingSlip" class="text-[11px] text-amber-700 font-semibold mt-1">Uploading slip...</div>
                <div v-else-if="paymentSlipUrl" class="mt-2 flex items-center gap-2">
                  <img :src="paymentSlipUrl" alt="Uploaded Slip" class="w-14 h-14 object-cover rounded-lg border border-emerald-300" />
                  <span class="text-[11px] font-bold text-emerald-700">Slip uploaded cleanly!</span>
                </div>
              </div>

              <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Transaction Ref / Note (Optional)</label>
                <input
                  v-model="transactionRef"
                  type="text"
                  placeholder="e.g. ABA #8849201"
                  class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-amber-400 focus:outline-none"
                />
              </div>
            </div>
          </div>

          <!-- Error / Success Banner -->
          <div v-if="errorMsg" class="rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-700">
            {{ errorMsg }}
          </div>
          <div v-if="successMsg" class="rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs font-semibold text-emerald-800">
            {{ successMsg }}
          </div>

          <!-- Submit Button -->
          <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
            <button
              type="button"
              class="px-4 py-2.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-600 hover:bg-slate-50"
              @click="$emit('close')"
            >
              Cancel
            </button>
            <button
              type="button"
              :disabled="submitting || uploadingSlip || !paymentSlipUrl"
              class="px-6 py-2.5 rounded-xl text-xs font-extrabold text-white shadow-lg transition disabled:opacity-50"
              style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
              @click="submitOrder"
            >
              {{ submitting ? 'Submitting...' : `Submit KHQR Payment ($${activePlan?.priceUsd?.toFixed(0) || '19'})` }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
interface PlanItem {
  code: string
  name: string
  nameKh: string
  priceUsd: number
  popular?: boolean
  features: string[]
}

const props = defineProps<{
  open: boolean
  eventItem: { id: string | number; title: string; slug: string } | null
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'submitted'): void
}>()

const plans = ref<PlanItem[]>([])
const merchant = ref<{ bankName: string; accountName: string; accountNumber: string; khqrImageUrl: string; telegramContact: string } | null>(null)
const loadingPlans = ref(false)
const selectedPlan = ref('vip_3d')
const paymentMethod = ref('ABA_KHQR')
const paymentSlipUrl = ref('')
const transactionRef = ref('')
const uploadingSlip = ref(false)
const submitting = ref(false)
const errorMsg = ref('')
const successMsg = ref('')

const activePlan = computed(() => plans.value.find(p => p.code === selectedPlan.value) || plans.value[0])

async function loadPlans() {
  loadingPlans.value = true
  try {
    const res = await $fetch<{ plans: PlanItem[]; merchant: any }>('/api/plans')
    plans.value = res.plans || []
    merchant.value = res.merchant || null
    if (plans.value.length && !plans.value.some(p => p.code === selectedPlan.value)) {
      const pop = plans.value.find(p => p.popular) || plans.value[0]
      selectedPlan.value = pop.code
    }
  } catch {
    errorMsg.value = 'Could not load pricing packages.'
  } finally {
    loadingPlans.value = false
  }
}

watch(() => props.open, (v) => {
  if (v) {
    errorMsg.value = ''
    successMsg.value = ''
    paymentSlipUrl.value = ''
    transactionRef.value = ''
    void loadPlans()
  }
})

async function onSlipFileChange(e: Event) {
  const input = e.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploadingSlip.value = true
  errorMsg.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    const res = await $fetch<{ url: string }>('/api/upload', { method: 'POST', body: fd })
    paymentSlipUrl.value = res.url
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to upload payment slip image.'
  } finally {
    uploadingSlip.value = false
  }
}

async function submitOrder() {
  if (!props.eventItem || !paymentSlipUrl.value || submitting.value) return
  submitting.value = true
  errorMsg.value = ''
  try {
    await $fetch('/api/orders', {
      method: 'POST',
      body: {
        eventId: Number(props.eventItem.id),
        planCode: selectedPlan.value,
        paymentMethod: paymentMethod.value,
        paymentSlipUrl: paymentSlipUrl.value,
        transactionRef: transactionRef.value.trim() || null
      }
    })
    successMsg.value = 'Payment submitted! Admin will verify and unlock your invitation shortly.'
    emit('submitted')
    setTimeout(() => {
      emit('close')
    }, 1100)
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to submit payment order.'
  } finally {
    submitting.value = false
  }
}
</script>
