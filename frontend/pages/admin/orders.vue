<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Auth Guard -->
    <div v-if="!user || user.role !== 'admin'" class="bg-white rounded-3xl border border-slate-200 p-10 text-center max-w-lg mx-auto">
      <h1 class="text-xl font-extrabold text-slate-900 mb-2">Admin Access Required</h1>
      <p class="text-sm text-slate-500 mb-5">Please sign in with an administrator account to manage KHQR orders and pricing plans.</p>
      <NuxtLink to="/admin/login" class="inline-block px-5 py-2.5 rounded-xl bg-blue-700 text-white text-sm font-bold">
        Go to Admin Sign In
      </NuxtLink>
    </div>

    <div v-else class="space-y-6">
      <!-- Page Header -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Admin Finance, Pricing &amp; Approvals</div>
          <h1 class="text-2xl font-extrabold text-slate-900">KHQR Orders &amp; Pricing Plans</h1>
        </div>
        <div class="flex items-center gap-2">
          <button
            v-if="activeTab === 'pricing'"
            type="button"
            class="px-4 py-2 rounded-xl text-xs font-extrabold text-white shadow-sm hover:brightness-110 transition"
            style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
            @click="openCreatePlan"
          >
            + Add Pricing Plan
          </button>
          <button
            type="button"
            :disabled="loading"
            class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
            @click="refreshAll"
          >
            {{ loading ? 'Refreshing...' : 'Refresh' }}
          </button>
        </div>
      </div>

      <!-- Main Section Tabs -->
      <div class="flex flex-wrap items-center gap-2 border-b border-slate-200">
        <button
          type="button"
          class="px-4 py-2.5 text-sm font-bold border-b-2 transition"
          :class="activeTab === 'orders' ? 'border-amber-600 text-amber-800' : 'border-transparent text-slate-500 hover:text-slate-800'"
          @click="activeTab = 'orders'"
        >
          KHQR Orders &amp; Revenue ({{ summary.totalOrders }})
        </button>
        <button
          type="button"
          class="px-4 py-2.5 text-sm font-bold border-b-2 transition"
          :class="activeTab === 'pricing' ? 'border-amber-600 text-amber-800' : 'border-transparent text-slate-500 hover:text-slate-800'"
          @click="activeTab = 'pricing'"
        >
          Pricing Plans &amp; Merchant KHQR ({{ plans.length }})
        </button>
        <button
          type="button"
          class="px-4 py-2.5 text-sm font-bold border-b-2 transition"
          :class="activeTab === 'events' ? 'border-amber-600 text-amber-800' : 'border-transparent text-slate-500 hover:text-slate-800'"
          @click="activeTab = 'events'"
        >
          Customer Events &amp; Unlock ({{ adminEvents.length }})
        </button>
      </div>

      <p v-if="toast" class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
        {{ errorMsg }}
      </p>

      <!-- ==================== TAB 1: KHQR ORDERS & REVENUE ==================== -->
      <div v-if="activeTab === 'orders'" class="space-y-6">
        <!-- Revenue & Order Funnel KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="rounded-2xl bg-white border border-amber-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase text-amber-800">Total Revenue (Paid)</div>
            <div class="text-2xl font-extrabold text-[#9a6c0f] mt-1">${{ summary.totalRevenueUsd.toFixed(2) }}</div>
          </div>
          <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase text-slate-500">Pending Review</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ summary.pendingCount }}</div>
          </div>
          <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase text-slate-500">Approved (Paid)</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ summary.paidCount }}</div>
          </div>
          <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-xs">
            <div class="text-[11px] font-bold uppercase text-slate-500">Rejected</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ summary.rejectedCount }}</div>
          </div>
        </div>

        <!-- Status Filter Pills & Order Search -->
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-2">
            <button
              v-for="tab in statusTabs"
              :key="tab.value"
              type="button"
              class="px-4 py-2 rounded-full text-xs font-bold border transition"
              :class="activeStatus === tab.value
                ? 'bg-slate-900 text-white border-slate-900'
                : 'bg-white text-slate-600 border-slate-200 hover:border-slate-400'"
              @click="activeStatus = tab.value; loadOrders()"
            >
              {{ tab.label }}
            </button>
          </div>
          <input
            v-model="orderSearch"
            type="search"
            placeholder="Search order code, phone, or event..."
            class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-amber-500"
            @keyup.enter="loadOrders"
          />
        </div>

        <!-- Orders Table / Mobile Cards -->
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
          <div v-if="loading && !orders.length" class="p-10 text-center text-sm text-slate-500">
            Loading KHQR payment orders...
          </div>
          <div v-else-if="!orders.length" class="p-12 text-center space-y-2">
            <div class="text-base font-extrabold text-slate-800">No orders found</div>
            <p class="text-xs text-slate-500">When customers submit KHQR payment slips from /me, they will appear here for 1-click approval.</p>
          </div>
          <template v-else>
            <!-- Mobile Card List (Zero Horizontal Scroll!) -->
            <div class="md:hidden divide-y divide-slate-100">
              <div v-for="ord in orders" :key="`mo-${ord.id}`" class="p-4 space-y-3 text-xs">
                <div class="flex items-center justify-between gap-2">
                  <span class="font-mono font-extrabold text-slate-900">{{ ord.orderCode }}</span>
                  <span
                    class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                    :class="ord.status === 'paid'
                      ? 'bg-emerald-100 text-emerald-800'
                      : ord.status === 'rejected'
                        ? 'bg-rose-100 text-rose-800'
                        : 'bg-amber-100 text-amber-800'"
                  >
                    {{ ord.status }}
                  </span>
                </div>

                <div class="flex items-start justify-between gap-3">
                  <div class="space-y-0.5 min-w-0">
                    <div class="font-extrabold text-slate-900 kh-text">{{ ord.eventTitle }}</div>
                    <div class="text-slate-600">{{ ord.userName }} &bull; {{ ord.userPhone || ord.userEmail }}</div>
                    <div class="pt-1">
                      <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold uppercase text-[10px]">
                        {{ ord.planCode }}
                      </span>
                      <span class="ml-1.5 font-extrabold text-sm text-[#9a6c0f]">${{ ord.amountUsd.toFixed(2) }}</span>
                    </div>
                  </div>
                  <button
                    v-if="ord.paymentSlipUrl"
                    type="button"
                    class="w-16 h-16 rounded-xl overflow-hidden border-2 border-amber-300 shrink-0 shadow-xs"
                    @click="previewSlip = ord.paymentSlipUrl"
                  >
                    <img :src="ord.paymentSlipUrl" alt="Bank Slip" class="w-full h-full object-cover" />
                  </button>
                </div>

                <div v-if="ord.status === 'pending'" class="grid grid-cols-2 gap-2 pt-1">
                  <button
                    type="button"
                    :disabled="busyId === ord.id"
                    class="py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 text-white disabled:opacity-50"
                    @click="approveOrder(ord)"
                  >
                    {{ busyId === ord.id ? '...' : 'Approve & Unlock' }}
                  </button>
                  <button
                    type="button"
                    :disabled="busyId === ord.id"
                    class="py-2.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 disabled:opacity-50"
                    @click="rejectOrder(ord)"
                  >
                    Reject
                  </button>
                </div>
                <div v-else class="text-[11px] text-slate-500">
                  {{ ord.adminNote || 'Processed' }} <span v-if="ord.approvedBy">by {{ ord.approvedBy }}</span>
                </div>
              </div>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead>
                  <tr class="bg-slate-50 text-[11px] font-bold uppercase text-slate-500 border-b border-slate-200">
                    <th class="px-4 py-3">Order &amp; Status</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Event &amp; Plan</th>
                    <th class="px-4 py-3">Bank Slip</th>
                    <th class="px-4 py-3 text-right">Approval Action</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                  <tr v-for="ord in orders" :key="ord.id" class="hover:bg-slate-50/70">
                    <td class="px-4 py-3.5 space-y-1">
                      <div class="font-mono font-extrabold text-slate-900">{{ ord.orderCode }}</div>
                      <span
                        class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                        :class="ord.status === 'paid'
                          ? 'bg-emerald-100 text-emerald-800'
                          : ord.status === 'rejected'
                            ? 'bg-rose-100 text-rose-800'
                            : 'bg-amber-100 text-amber-800'"
                      >
                        {{ ord.status }}
                      </span>
                      <div class="text-[10px] text-slate-400">{{ formatDate(ord.createdAt) }}</div>
                    </td>

                    <td class="px-4 py-3.5 space-y-0.5">
                      <div class="font-bold text-slate-900">{{ ord.userName }}</div>
                      <div class="text-slate-500">{{ ord.userEmail }}</div>
                      <div v-if="ord.userPhone" class="text-slate-500">{{ ord.userPhone }}</div>
                    </td>

                    <td class="px-4 py-3.5 space-y-0.5">
                      <div class="font-bold text-slate-900 kh-text">{{ ord.eventTitle }}</div>
                      <div>
                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-extrabold uppercase text-[10px]">
                          {{ ord.planCode }}
                        </span>
                        <span class="ml-1.5 font-extrabold text-sm text-[#9a6c0f]">${{ ord.amountUsd.toFixed(2) }}</span>
                      </div>
                      <div class="text-[11px] text-slate-500">
                        {{ ord.paymentMethod.replace('_', ' ') }}
                        <span v-if="ord.transactionRef"> &bull; Ref: {{ ord.transactionRef }}</span>
                      </div>
                    </td>

                    <td class="px-4 py-3.5">
                      <button
                        v-if="ord.paymentSlipUrl"
                        type="button"
                        class="group relative w-16 h-16 rounded-xl overflow-hidden border-2 border-slate-200 hover:border-amber-500 transition shadow-xs"
                        @click="previewSlip = ord.paymentSlipUrl"
                      >
                        <img :src="ord.paymentSlipUrl" alt="Bank Slip" class="w-full h-full object-cover" />
                        <span class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-[10px] font-bold text-white transition">
                          Zoom
                        </span>
                      </button>
                      <span v-else class="text-slate-400">No slip</span>
                    </td>

                    <td class="px-4 py-3.5 text-right space-y-1.5">
                      <div v-if="ord.status === 'pending'" class="inline-flex items-center gap-1.5">
                        <button
                          type="button"
                          :disabled="busyId === ord.id"
                          class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 shadow-xs"
                          @click="approveOrder(ord)"
                        >
                          {{ busyId === ord.id ? '...' : 'Approve & Unlock' }}
                        </button>
                        <button
                          type="button"
                          :disabled="busyId === ord.id"
                          class="px-3 py-2 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 disabled:opacity-50"
                          @click="rejectOrder(ord)"
                        >
                          Reject
                        </button>
                      </div>
                      <div v-else class="text-[11px] text-slate-500">
                        <div class="font-semibold">{{ ord.adminNote || 'Processed' }}</div>
                        <div v-if="ord.approvedBy" class="text-[10px] text-slate-400">by {{ ord.approvedBy }}</div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </template>
        </div>
      </div>

      <!-- ==================== TAB 2: PRICING PLANS CRUD & MERCHANT KHQR SETTINGS ==================== -->
      <div v-else-if="activeTab === 'pricing'" class="space-y-8">
        <!-- Pricing Packages Grid (Full Admin CRUD) -->
        <div class="space-y-3">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Invitation Pricing Packages (Live MySQL)</h2>
              <p class="text-xs text-slate-500">Any price or feature change here updates the Customer KHQR Checkout modal immediately.</p>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div
              v-for="p in plans"
              :key="p.id"
              class="rounded-2xl bg-white border-2 p-5 shadow-xs flex flex-col justify-between space-y-4 transition"
              :class="p.popular ? 'border-amber-400' : 'border-slate-200'"
            >
              <div class="space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="font-mono text-[10px] font-bold uppercase px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                        {{ p.code }}
                      </span>
                      <span
                        v-if="p.popular"
                        class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-amber-500 text-white"
                      >
                        Popular
                      </span>
                      <span
                        class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full"
                        :class="p.isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600'"
                      >
                        {{ p.isActive ? 'Active' : 'Hidden' }}
                      </span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mt-1.5">{{ p.name }}</h3>
                    <div v-if="p.nameKh" class="text-xs font-semibold text-amber-800 kh-text">{{ p.nameKh }}</div>
                  </div>
                  <div class="text-right shrink-0">
                    <div class="text-2xl font-extrabold text-[#9a6c0f]">${{ p.priceUsd.toFixed(2) }}</div>
                    <div class="text-[10px] text-slate-400">Order #{{ p.sortOrder }}</div>
                  </div>
                </div>

                <ul class="space-y-1 text-xs text-slate-600 border-t border-slate-100 pt-2.5">
                  <li v-for="(feat, fi) in p.features" :key="fi">&bull; {{ feat }}</li>
                </ul>
              </div>

              <div class="grid grid-cols-3 gap-1.5 pt-2 border-t border-slate-100">
                <button
                  type="button"
                  class="py-1.5 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800"
                  @click="openEditPlan(p)"
                >
                  Edit
                </button>
                <button
                  type="button"
                  :disabled="planBusyId === p.id"
                  class="py-1.5 rounded-xl text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 disabled:opacity-50"
                  @click="togglePlanActive(p)"
                >
                  {{ p.isActive ? 'Hide' : 'Show' }}
                </button>
                <button
                  type="button"
                  :disabled="planBusyId === p.id"
                  class="py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 disabled:opacity-50"
                  @click="deletePlan(p)"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Merchant Receiving KHQR & Bank Details -->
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

        <!-- Google & Telegram Social Login Settings (Stored Safely in MySQL) -->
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
      </div>

      <!-- ==================== TAB 3: CUSTOMER EVENTS & MANUAL UNLOCK ==================== -->
      <div v-else class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
          <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div>
              <h2 class="text-base font-extrabold text-slate-900">All Customer Invitations ({{ adminEvents.length }})</h2>
              <p class="text-xs text-slate-500">Inspect every couple's live wedding card or manually unlock VIP / cash-paid events.</p>
            </div>
            <input
              v-model="eventSearch"
              type="search"
              placeholder="Search couple, owner, or slug..."
              class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 text-xs"
              @keyup.enter="loadAdminEvents"
            />
          </div>
          <div v-if="!adminEvents.length" class="p-10 text-center text-xs text-slate-500">
            No customer events found.
          </div>
          <div v-else class="divide-y divide-slate-100">
            <div
              v-for="ev in adminEvents"
              :key="ev.id"
              class="p-4 sm:px-5 flex flex-wrap items-center justify-between gap-3 text-xs hover:bg-slate-50/70"
            >
              <div class="space-y-0.5 min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span
                    class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                    :class="ev.isPaid ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                  >
                    {{ ev.isPaid ? `PAID • ${ev.planCode.toUpperCase()}` : 'FREE PREVIEW' }}
                  </span>
                  <span class="text-[11px] text-slate-400 font-mono">/i/{{ ev.slug }}</span>
                </div>
                <div class="text-sm font-extrabold text-slate-900 kh-text">{{ ev.title }}</div>
                <div class="text-slate-500">
                  Owner: <strong class="text-slate-700">{{ ev.ownerName }}</strong> ({{ ev.ownerPhone || ev.ownerEmail }}) &bull;
                  Template: {{ ev.templateName }} &bull; {{ ev.guestsCount }} Guests
                </div>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <a
                  :href="`/i/${ev.slug}?preview=1`"
                  target="_blank"
                  class="px-3 py-1.5 rounded-xl font-bold border border-slate-200 text-slate-700 hover:bg-slate-50"
                >
                  Preview Live
                </a>
                <button
                  type="button"
                  :disabled="eventBusyId === ev.id"
                  class="px-3.5 py-1.5 rounded-xl font-extrabold transition disabled:opacity-50"
                  :class="ev.isPaid
                    ? 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                    : 'bg-emerald-600 text-white hover:bg-emerald-700'"
                  @click="toggleEventPaid(ev)"
                >
                  {{ eventBusyId === ev.id ? '...' : (ev.isPaid ? 'Revert to Free' : 'Manual Unlock (Paid)') }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create / Edit Pricing Plan Modal -->
    <Teleport to="body">
      <div
        v-if="planModalOpen"
        class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
        @click.self="planModalOpen = false"
      >
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-amber-200 overflow-hidden my-6">
          <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between">
            <h3 class="text-sm font-extrabold">
              {{ editingPlanId ? 'Edit Pricing Package' : 'Create New Pricing Package' }}
            </h3>
            <button type="button" class="text-slate-300 hover:text-white text-lg font-bold" @click="planModalOpen = false">&times;</button>
          </div>
          <form class="p-5 space-y-3.5 text-xs" @submit.prevent="savePlan">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block font-bold text-slate-700 mb-1">Package Name (EN) *</label>
                <input v-model="planForm.name" required class="w-full px-3 py-2 rounded-xl border border-slate-300" placeholder="VIP 3D Luxury" />
              </div>
              <div>
                <label class="block font-bold text-slate-700 mb-1">Package Name (Khmer)</label>
                <input v-model="planForm.nameKh" class="w-full px-3 py-2 rounded-xl border border-slate-300 kh-text" placeholder="កញ្ចប់ VIP 3D" />
              </div>
              <div>
                <label class="block font-bold text-slate-700 mb-1">Price (USD) *</label>
                <input v-model.number="planForm.priceUsd" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold" />
              </div>
              <div>
                <label class="block font-bold text-slate-700 mb-1">Plan Code (Slug)</label>
                <input v-model="planForm.code" class="w-full px-3 py-2 rounded-xl border border-slate-300 font-mono" placeholder="vip_3d" />
              </div>
              <div>
                <label class="block font-bold text-slate-700 mb-1">Sort Order</label>
                <input v-model.number="planForm.sortOrder" type="number" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300" />
              </div>
              <div class="flex items-center gap-4 pt-5">
                <label class="inline-flex items-center gap-1.5 font-bold text-slate-700 cursor-pointer">
                  <input v-model="planForm.popular" type="checkbox" class="rounded text-amber-600" />
                  <span>Popular Badge</span>
                </label>
                <label class="inline-flex items-center gap-1.5 font-bold text-slate-700 cursor-pointer">
                  <input v-model="planForm.isActive" type="checkbox" class="rounded text-emerald-600" />
                  <span>Active</span>
                </label>
              </div>
            </div>

            <div>
              <label class="block font-bold text-slate-700 mb-1">Features (1 feature per line)</label>
              <textarea
                v-model="planForm.featuresText"
                rows="4"
                class="w-full px-3 py-2 rounded-xl border border-slate-300 leading-relaxed"
                placeholder="Unlock all 53 templates&#10;Remove preview watermark&#10;Unlimited guests & RSVP"
              />
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
              <button type="button" class="px-4 py-2 rounded-xl font-bold border border-slate-200 text-slate-600" @click="planModalOpen = false">
                Cancel
              </button>
              <button
                type="submit"
                :disabled="savingPlan"
                class="px-5 py-2 rounded-xl font-extrabold text-white shadow disabled:opacity-50"
                style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
              >
                {{ savingPlan ? 'Saving...' : (editingPlanId ? 'Update Package' : 'Create Package') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <!-- Slip Zoom Lightbox -->
    <Teleport to="body">
      <div
        v-if="previewSlip"
        class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
        @click.self="previewSlip = ''"
      >
        <div class="relative max-w-xl w-full bg-white p-3 rounded-2xl shadow-2xl">
          <button
            type="button"
            aria-label="Close preview"
            class="absolute top-2 right-2 w-8 h-8 rounded-full bg-slate-900/90 text-white font-bold flex items-center justify-center shadow"
            @click="previewSlip = ''"
          >
            &times;
          </button>
          <img :src="previewSlip" alt="KHQR Payment Slip" class="w-full max-h-[80vh] object-contain rounded-xl" />
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
interface PricingPlan {
  id: number
  code: string
  name: string
  nameKh: string
  priceUsd: number
  popular: boolean
  isActive: boolean
  sortOrder: number
  features: string[]
}

const { user, fetchUser } = useAuth()
useHead({ title: 'KHQR Orders & Pricing — Admin | DG.Theabka' })
await fetchUser()

const activeTab = ref<'orders' | 'pricing' | 'events'>('orders')
const orders = ref<any[]>([])
const plans = ref<PricingPlan[]>([])
const adminEvents = ref<any[]>([])
const orderSearch = ref('')
const eventSearch = ref('')
const eventBusyId = ref<string | null>(null)
const summary = ref({
  totalOrders: 0,
  pendingCount: 0,
  paidCount: 0,
  rejectedCount: 0,
  totalRevenueUsd: 0
})
const activeStatus = ref('all')
const loading = ref(false)
const busyId = ref<number | null>(null)
const planBusyId = ref<number | null>(null)
const toast = ref('')
const errorMsg = ref('')
const previewSlip = ref('')

// Pricing Plan Modal State
const planModalOpen = ref(false)
const editingPlanId = ref<number | null>(null)
const savingPlan = ref(false)
const planForm = reactive({
  code: '',
  name: '',
  nameKh: '',
  priceUsd: 9,
  sortOrder: 1,
  popular: false,
  isActive: true,
  featuresText: ''
})

// Merchant KHQR Settings State
const uploadingKhqr = ref(false)
const savingMerchant = ref(false)
const merchantForm = reactive({
  bankName: '',
  accountName: '',
  accountNumber: '',
  khqrImageUrl: '',
  telegramContact: ''
})

// Google & Telegram OAuth Settings State
const savingSocial = ref(false)
const socialHasToken = ref(false)
const socialForm = reactive({
  googleClientId: '',
  telegramBotUsername: '',
  telegramBotToken: ''
})

const statusTabs = [
  { value: 'all', label: 'All Orders' },
  { value: 'pending', label: 'Pending Review' },
  { value: 'paid', label: 'Approved (Paid)' },
  { value: 'rejected', label: 'Rejected' }
]

async function loadOrders() {
  if (!user.value || user.value.role !== 'admin') return
  loading.value = true
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const params = new URLSearchParams()
    if (activeStatus.value !== 'all') params.set('status', activeStatus.value)
    if (orderSearch.value.trim()) params.set('search', orderSearch.value.trim())
    const qs = params.toString() ? `?${params.toString()}` : ''
    const res = await $fetch<{ orders: any[]; summary: any }>(`/api/admin/orders${qs}`, { headers })
    orders.value = res.orders || []
    if (res.summary) summary.value = res.summary
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to load orders.'
  } finally {
    loading.value = false
  }
}

async function loadPlansAndMerchant() {
  if (!user.value || user.value.role !== 'admin') return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const res = await $fetch<{ plans: PricingPlan[]; merchant: any }>('/api/admin/plans', { headers })
    plans.value = res.plans || []
    if (res.merchant) {
      merchantForm.bankName = res.merchant.bankName || ''
      merchantForm.accountName = res.merchant.accountName || ''
      merchantForm.accountNumber = res.merchant.accountNumber || ''
      merchantForm.khqrImageUrl = res.merchant.khqrImageUrl || ''
      merchantForm.telegramContact = res.merchant.telegramContact || ''
    }
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to load pricing plans.'
  }
}

async function loadAdminEvents() {
  if (!user.value || user.value.role !== 'admin') return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const qs = eventSearch.value.trim() ? `?search=${encodeURIComponent(eventSearch.value.trim())}` : ''
    const res = await $fetch<{ events: any[] }>(`/api/admin/events${qs}`, { headers })
    adminEvents.value = res.events || []
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to load customer events.'
  }
}

async function toggleEventPaid(ev: any) {
  const nextPaid = !ev.isPaid
  if (!confirm(nextPaid ? `Manually unlock "${ev.title}" as PAID?` : `Revert "${ev.title}" back to FREE PREVIEW?`)) return
  eventBusyId.value = ev.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/events/${ev.id}/billing`, {
      method: 'PATCH',
      body: { isPaid: nextPaid, planCode: nextPaid ? 'vip_3d' : 'free' }
    })
    toast.value = nextPaid ? `Unlocked "${ev.title}" as PAID!` : `Reverted "${ev.title}" to FREE PREVIEW.`
    await loadAdminEvents()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || err?.data?.statusMessage || 'Failed to update event billing.'
  } finally {
    eventBusyId.value = null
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

async function refreshAll() {
  errorMsg.value = ''
  await Promise.all([loadOrders(), loadPlansAndMerchant(), loadAdminEvents(), loadSocialAuth()])
}

function openCreatePlan() {
  editingPlanId.value = null
  planForm.code = ''
  planForm.name = ''
  planForm.nameKh = ''
  planForm.priceUsd = 15
  planForm.sortOrder = plans.value.length + 1
  planForm.popular = false
  planForm.isActive = true
  planForm.featuresText = 'Unlock all templates\nUnlimited personalized guest links\nRSVP & Guest Wishes'
  planModalOpen.value = true
}

function openEditPlan(p: PricingPlan) {
  editingPlanId.value = p.id
  planForm.code = p.code
  planForm.name = p.name
  planForm.nameKh = p.nameKh || ''
  planForm.priceUsd = p.priceUsd
  planForm.sortOrder = p.sortOrder
  planForm.popular = p.popular
  planForm.isActive = p.isActive
  planForm.featuresText = (p.features || []).join('\n')
  planModalOpen.value = true
}

async function savePlan() {
  if (savingPlan.value) return
  savingPlan.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    const payload = {
      code: planForm.code.trim() || undefined,
      name: planForm.name.trim(),
      nameKh: planForm.nameKh.trim(),
      priceUsd: Number(planForm.priceUsd),
      sortOrder: Number(planForm.sortOrder),
      popular: planForm.popular,
      isActive: planForm.isActive,
      features: planForm.featuresText.split('\n').map(s => s.trim()).filter(Boolean)
    }

    if (editingPlanId.value) {
      await $fetch(`/api/admin/plans/${editingPlanId.value}`, { method: 'PUT', body: payload })
      toast.value = `Updated pricing package "${payload.name}" ($${payload.priceUsd.toFixed(2)}).`
    } else {
      await $fetch('/api/admin/plans', { method: 'POST', body: payload })
      toast.value = `Created pricing package "${payload.name}" ($${payload.priceUsd.toFixed(2)}).`
    }

    planModalOpen.value = false
    await loadPlansAndMerchant()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to save pricing package.'
  } finally {
    savingPlan.value = false
  }
}

async function togglePlanActive(p: PricingPlan) {
  planBusyId.value = p.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/plans/${p.id}`, {
      method: 'PUT',
      body: { isActive: !p.isActive }
    })
    toast.value = `Package "${p.name}" is now ${!p.isActive ? 'Active' : 'Hidden'}.`
    await loadPlansAndMerchant()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to update status.'
  } finally {
    planBusyId.value = null
  }
}

async function deletePlan(p: PricingPlan) {
  if (!confirm(`Delete pricing package "${p.name}" ($${p.priceUsd.toFixed(2)})?`)) return
  planBusyId.value = p.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/plans/${p.id}`, { method: 'DELETE' })
    toast.value = `Deleted pricing package "${p.name}".`
    await loadPlansAndMerchant()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to delete package.'
  } finally {
    planBusyId.value = null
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
    await loadPlansAndMerchant()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to save merchant settings.'
  } finally {
    savingMerchant.value = false
  }
}

async function approveOrder(ord: any) {
  if (!confirm(`Approve ${ord.orderCode} ($${ord.amountUsd.toFixed(2)}) and unlock "${ord.eventTitle}"?`)) return
  busyId.value = ord.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/orders/${ord.id}/approve`, {
      method: 'POST',
      body: { adminNote: 'KHQR payment verified & invitation unlocked.' }
    })
    toast.value = `Approved ${ord.orderCode}! Invitation is now unlocked.`
    await loadOrders()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to approve order.'
  } finally {
    busyId.value = null
  }
}

async function rejectOrder(ord: any) {
  const reason = prompt(`Enter rejection reason for ${ord.orderCode}:`, 'Payment amount does not match or slip unclear')
  if (!reason || reason.trim().length < 3) return
  busyId.value = ord.id
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/admin/orders/${ord.id}/reject`, {
      method: 'POST',
      body: { adminNote: reason.trim() }
    })
    toast.value = `Order ${ord.orderCode} rejected.`
    await loadOrders()
  } catch (err: any) {
    errorMsg.value = err?.data?.message || 'Failed to reject order.'
  } finally {
    busyId.value = null
  }
}

function formatDate(iso?: string) {
  if (!iso) return ''
  return iso.replace('T', ' ').slice(0, 16)
}

await refreshAll()
</script>
