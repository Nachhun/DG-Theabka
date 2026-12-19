<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
    <!-- Unauthenticated Prompt -->
    <div v-if="!user" class="max-w-lg mx-auto bg-white rounded-3xl border border-slate-200 p-8 text-center shadow-sm">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-700 font-extrabold text-xl flex items-center justify-center mb-4">
        ME
      </div>
      <h1 class="text-2xl font-extrabold text-slate-900 mb-2">Sign In to Your Account</h1>
      <p class="text-sm text-slate-500 mb-6 kh-text">
        សូមចូលគណនី ដើម្បីមើលប្រវត្តិការបញ្ជាទិញ (Order History) គ្រប់គ្រងកម្មវិធី និងបញ្ជីភ្ញៀវរបស់អ្នក។
      </p>
      <div class="flex items-center justify-center gap-3">
        <NuxtLink to="/login" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800">
          Sign In
        </NuxtLink>
        <NuxtLink to="/register" class="px-5 py-2.5 rounded-xl text-sm font-bold border border-slate-300 text-slate-700 hover:bg-slate-50">
          Join Free
        </NuxtLink>
      </div>
    </div>

    <template v-else>
      <!-- User Profile Banner -->
      <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm mb-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
          <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-700 to-amber-500 text-white text-2xl font-extrabold flex items-center justify-center shadow-md shrink-0">
            {{ userInitials }}
          </div>
          <div>
            <div class="flex items-center gap-2">
              <h1 class="text-2xl font-extrabold text-slate-900">{{ user.name }}</h1>
              <span
                class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase"
                :class="user.role === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-700'"
              >
                {{ user.role }}
              </span>
            </div>
            <p class="text-sm text-slate-500">{{ user.email }} <span v-if="user.phone">&bull; {{ user.phone }}</span></p>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
          <NuxtLink to="/" class="px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-200 text-slate-700 hover:bg-slate-50">
            Browse Templates
          </NuxtLink>
          <button
            type="button"
            class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 shadow-sm"
            @click="openCreateOrder()"
          >
            + New Invitation Order
          </button>
        </div>
      </div>

      <!-- Summary KPI Strip -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 mb-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase text-slate-500">Total Orders / Events</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ events.length }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase text-slate-500">Total Invited Guests</div>
          <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ totals.guests }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase text-slate-500">Sent Invitations</div>
          <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ totals.sent }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
          <div class="text-xs font-bold uppercase text-slate-500">Confirmed Attending</div>
          <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ totals.attending }}</div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="flex items-center gap-2 border-b border-slate-200 mb-6">
        <button
          type="button"
          class="px-4 py-2.5 text-sm font-bold border-b-2 transition"
          :class="activeTab === 'orders' ? 'border-blue-700 text-blue-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
          @click="activeTab = 'orders'"
        >
          Order &amp; Event History ({{ events.length }})
        </button>
        <button
          type="button"
          class="px-4 py-2.5 text-sm font-bold border-b-2 transition"
          :class="activeTab === 'profile' ? 'border-blue-700 text-blue-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
          @click="activeTab = 'profile'"
        >
          My Profile Settings
        </button>
      </div>

      <p v-if="toast" class="mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
        {{ toast }}
      </p>
      <p v-if="errorMsg" class="mb-5 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
        {{ errorMsg }}
      </p>

      <!-- TAB 1: ORDER & EVENT HISTORY (FULL USER CRUD) -->
      <div v-if="activeTab === 'orders'">
        <div v-if="events.length === 0" class="bg-white rounded-3xl border border-slate-200 p-12 text-center">
          <h2 class="text-lg font-extrabold text-slate-900 mb-2">No Invitation Orders Yet</h2>
          <p class="text-sm text-slate-500 mb-5">Pick a template from the gallery or create your first invitation order now.</p>
          <button
            type="button"
            class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800"
            @click="openCreateOrder()"
          >
            + Create First Invitation
          </button>
        </div>

        <div v-else class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
              Showing {{ filteredEvents.length }} of {{ events.length }} order(s)
            </div>
            <input
              v-model="orderSearch"
              type="text"
              placeholder="Search order title, host, or venue..."
              class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-600"
            />
          </div>
          <!-- Mobile Native Card List (Zero Horizontal Scroll!) -->
          <div class="md:hidden divide-y divide-slate-100">
            <div v-for="ev in filteredEvents" :key="`m-${ev.id}`" class="p-4 space-y-3">
              <div class="flex items-start justify-between gap-2">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span class="text-[11px] font-mono text-slate-400">#{{ ev.id.slice(-6).toUpperCase() }}</span>
                  <span
                    v-if="(ev as any).isPaid"
                    class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 uppercase"
                  >
                    PAID &bull; {{ ((ev as any).planCode || 'VIP').toUpperCase() }}
                  </span>
                  <span
                    v-else
                    class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 uppercase"
                  >
                    FREE PREVIEW
                  </span>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 shrink-0 max-w-[150px] truncate">
                  {{ ev.templateName }}
                </span>
              </div>

              <div>
                <div class="text-sm font-extrabold text-slate-900 kh-text leading-snug">{{ ev.title }}</div>
                <div class="text-xs text-slate-500 mt-0.5 kh-text">{{ ev.hostLine }} &bull; {{ ev.eventType }}</div>
              </div>

              <div class="rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-600 space-y-0.5">
                <div class="font-semibold text-slate-800">{{ ev.eventDate.replace('T', ' ') }}</div>
                <div class="kh-text truncate">{{ ev.venueName }}</div>
              </div>

              <div class="grid grid-cols-3 gap-2 text-center text-[11px] font-bold">
                <div class="rounded-lg bg-slate-100 text-slate-700 py-1.5">{{ ev.stats.total }} Guests</div>
                <div class="rounded-lg bg-amber-50 text-amber-700 py-1.5">{{ ev.stats.sent }} Sent</div>
                <div class="rounded-lg bg-emerald-50 text-emerald-700 py-1.5">{{ ev.stats.attending }} RSVP</div>
              </div>

              <!-- Primary Royal Gold Pay KHQR Button on Mobile -->
              <button
                v-if="!(ev as any).isPaid"
                type="button"
                class="w-full py-2.5 rounded-xl text-xs font-extrabold text-white shadow-sm active:scale-[0.99] transition"
                style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
                @click="openCheckout(ev)"
              >
                Pay KHQR &amp; Unlock Full Invitation
              </button>

              <!-- Clean 2-Column Mobile Action Grid -->
              <div class="grid grid-cols-2 gap-2">
                <NuxtLink
                  :to="`/dashboard/events/${ev.id}/guests`"
                  class="text-center py-2 rounded-xl text-xs font-bold bg-blue-700 text-white"
                >
                  Guests &amp; Send
                </NuxtLink>
                <NuxtLink
                  :to="`/dashboard?edit=${ev.id}`"
                  class="text-center py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-800"
                >
                  Edit / Photos
                </NuxtLink>
                <a
                  :href="`/i/${ev.slug}?preview=1`"
                  target="_blank"
                  class="text-center py-2 rounded-xl text-xs font-bold border border-slate-200 text-slate-700"
                >
                  View Card
                </a>
                <button
                  type="button"
                  class="text-center py-2 rounded-xl text-xs font-bold border border-slate-200 text-slate-700"
                  @click="copyOrderLink(ev)"
                >
                  Copy Link
                </button>
                <NuxtLink
                  :to="`/dashboard/events/${ev.id}/checkin`"
                  class="text-center py-2 rounded-xl text-xs font-bold bg-amber-50 text-amber-800"
                >
                  Check-In QR
                </NuxtLink>
                <button
                  type="button"
                  class="text-center py-2 rounded-xl text-xs font-bold bg-red-50 text-red-700"
                  @click="deleteOrder(ev)"
                >
                  Delete
                </button>
              </div>
            </div>
          </div>

          <!-- Desktop Table View -->
          <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-slate-50 text-xs font-bold uppercase text-slate-500 border-b border-slate-200">
                  <th class="px-5 py-3.5">Order / Event</th>
                  <th class="px-5 py-3.5">Template</th>
                  <th class="px-5 py-3.5">Date &amp; Venue</th>
                  <th class="px-5 py-3.5">Guests Funnel</th>
                  <th class="px-5 py-3.5 text-right">Actions (CRUD)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-sm">
                <tr v-for="ev in filteredEvents" :key="ev.id" class="hover:bg-slate-50/60">
                  <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="text-[11px] font-mono text-slate-400">#{{ ev.id.slice(-6).toUpperCase() }}</span>
                      <span
                        v-if="(ev as any).isPaid"
                        class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 uppercase"
                      >
                        PAID &bull; {{ ((ev as any).planCode || 'VIP').toUpperCase() }}
                      </span>
                      <span
                        v-else
                        class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 uppercase"
                      >
                        FREE PREVIEW
                      </span>
                    </div>
                    <div class="font-extrabold text-slate-900 kh-text mt-0.5">{{ ev.title }}</div>
                    <div class="text-xs text-slate-500">{{ ev.hostLine }} &bull; {{ ev.eventType }}</div>
                  </td>

                  <td class="px-5 py-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                      {{ ev.templateName }}
                    </span>
                  </td>

                  <td class="px-5 py-4 text-xs text-slate-600">
                    <div class="font-semibold text-slate-800">{{ ev.eventDate.replace('T', ' ') }}</div>
                    <div class="kh-text mt-0.5">{{ ev.venueName }}</div>
                  </td>

                  <td class="px-5 py-4">
                    <div class="flex flex-wrap gap-1.5 text-[11px] font-bold">
                      <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">{{ ev.stats.total }} Guests</span>
                      <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-700">{{ ev.stats.sent }} Sent</span>
                      <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700">{{ ev.stats.attending }} RSVP</span>
                    </div>
                  </td>

                  <td class="px-5 py-4 text-right">
                    <div class="inline-flex flex-wrap justify-end gap-1.5">
                      <button
                        v-if="!(ev as any).isPaid"
                        type="button"
                        class="px-3 py-1.5 rounded-lg text-xs font-extrabold text-white shadow-sm hover:brightness-110 transition"
                        style="background: linear-gradient(135deg, #c99726 0%, #9a6c0f 100%);"
                        @click="openCheckout(ev)"
                      >
                        Pay KHQR &amp; Unlock
                      </button>
                      <NuxtLink
                        :to="`/dashboard/events/${ev.id}/guests`"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-700 text-white hover:bg-blue-800"
                      >
                        Guests &amp; Send
                      </NuxtLink>
                      <NuxtLink
                        :to="`/dashboard/events/${ev.id}/checkin`"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 hover:bg-amber-100"
                      >
                        Check-In
                      </NuxtLink>
                      <NuxtLink
                        :to="`/dashboard?edit=${ev.id}`"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200"
                      >
                        Edit / Media
                      </NuxtLink>
                      <button
                        type="button"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50"
                        @click="copyOrderLink(ev)"
                      >
                        Copy Link
                      </button>
                      <a
                        :href="`/i/${ev.slug}?preview=1`"
                        target="_blank"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50"
                      >
                        View Card
                      </a>
                      <button
                        type="button"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-50 text-red-700 hover:bg-red-100"
                        @click="deleteOrder(ev)"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- KHQR Payment History -->
        <div v-if="paymentOrders.length" class="mt-6 bg-white rounded-2xl border border-amber-200/80 overflow-hidden shadow-sm">
          <div class="px-5 py-3.5 bg-amber-50/60 border-b border-amber-200/60 flex items-center justify-between">
            <div class="text-xs font-extrabold uppercase tracking-wider text-amber-900">
              KHQR Payment Receipts &amp; Approval Status ({{ paymentOrders.length }})
            </div>
          </div>
          <div class="divide-y divide-slate-100">
            <div
              v-for="ord in paymentOrders"
              :key="ord.id"
              class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs"
            >
              <div class="space-y-0.5">
                <div class="flex items-center gap-2">
                  <span class="font-mono font-bold text-slate-800">{{ ord.orderCode }}</span>
                  <span
                    class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase"
                    :class="ord.status === 'paid'
                      ? 'bg-emerald-100 text-emerald-800'
                      : ord.status === 'rejected'
                        ? 'bg-rose-100 text-rose-800'
                        : 'bg-amber-100 text-amber-800'"
                  >
                    {{ ord.status === 'paid' ? 'Approved (Paid)' : ord.status === 'rejected' ? 'Rejected' : 'Pending Review' }}
                  </span>
                </div>
                <div class="font-bold text-slate-900 kh-text">{{ ord.eventTitle || `Event #${ord.eventId}` }}</div>
                <div class="text-slate-500">
                  Plan: <span class="font-bold uppercase">{{ ord.planCode }}</span> &bull;
                  <span class="font-extrabold text-[#9a6c0f]">${{ ord.amountUsd.toFixed(2) }}</span> &bull;
                  {{ ord.paymentMethod.replace('_', ' ') }}
                  <span v-if="ord.transactionRef"> &bull; Ref: {{ ord.transactionRef }}</span>
                </div>
                <div v-if="ord.adminNote" class="text-[11px] font-semibold" :class="ord.status === 'rejected' ? 'text-rose-700' : 'text-emerald-700'">
                  Admin Note: {{ ord.adminNote }}
                </div>
              </div>
              <a
                v-if="ord.paymentSlipUrl"
                :href="ord.paymentSlipUrl"
                target="_blank"
                class="px-3 py-1.5 rounded-lg border border-slate-200 font-bold text-slate-700 hover:bg-slate-50"
              >
                View Slip
              </a>
            </div>
          </div>
        </div>

        <!-- KHQR Checkout Modal -->
        <KhqrCheckoutModal
          :open="checkoutOpen"
          :event-item="checkoutEvent"
          @close="checkoutOpen = false"
          @submitted="onPaymentSubmitted"
        />
      </div>

      <!-- TAB 2: USER PROFILE & SECURITY SETTINGS -->
      <div v-else class="grid md:grid-cols-2 gap-6 items-start">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
          <h2 class="text-lg font-extrabold text-slate-900 mb-1">Update My Profile</h2>
          <p class="text-xs text-slate-500 mb-5">Changes are saved directly to your Laravel MySQL account.</p>

          <form class="space-y-4" @submit.prevent="saveProfile">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
              <input v-model="profileForm.name" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Email (Login ID)</label>
              <input :value="user.email" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-500" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Phone / Telegram</label>
              <input v-model="profileForm.phone" placeholder="012 345 678" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <button
              type="submit"
              :disabled="savingProfile"
              class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50"
            >
              {{ savingProfile ? 'Saving...' : 'Save Profile' }}
            </button>
          </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
          <h2 class="text-lg font-extrabold text-slate-900 mb-1">Change Password</h2>
          <p class="text-xs text-slate-500 mb-5">Keep your account secure with a strong password (min 6 characters).</p>

          <form class="space-y-4" @submit.prevent="savePassword">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Current Password</label>
              <input v-model="passwordForm.currentPassword" type="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">New Password</label>
              <input v-model="passwordForm.newPassword" type="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password</label>
              <input v-model="passwordForm.confirmPassword" type="password" required minlength="6" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
            </div>
            <button
              type="submit"
              :disabled="savingPassword"
              class="px-5 py-2.5 rounded-xl text-sm font-bold bg-slate-900 text-white hover:bg-slate-800 disabled:opacity-50"
            >
              {{ savingPassword ? 'Updating...' : 'Update Password' }}
            </button>
          </form>
        </div>
      </div>

      <!-- Create New Order / Event Modal (Full Cambodian Wedding Details Pre-Filled) -->
      <div
        v-if="showCreateModal"
        class="fixed inset-0 z-50 bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
        @click.self="showCreateModal = false"
      >
        <div
          class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-h-[92vh] overflow-y-auto p-6 sm:p-7 my-auto transition-all"
          :class="showOrderPreview ? 'max-w-6xl' : 'max-w-3xl'"
        >
          <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100 mb-5">
            <div>
              <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Ready-to-Edit Template Information</span>
              <h2 class="text-xl font-extrabold text-slate-900 mt-0.5 kh-text">Create New Invitation Order (បង្កើតធៀបអញ្ជើញថ្មី)</h2>
              <p class="text-xs text-slate-500 mt-0.5 kh-text">Template text is pre-filled — simply update the Groom, Bride, Parents, Ceremony Date, Location, and Photos.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <button
                type="button"
                class="px-3.5 py-2 rounded-xl text-xs font-bold border transition"
                :class="showOrderPreview ? 'bg-amber-50 border-amber-300 text-amber-900' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'"
                @click="showOrderPreview = !showOrderPreview"
              >
                {{ showOrderPreview ? 'Hide Live Preview' : 'Live Card Preview' }}
              </button>
              <button type="button" class="w-8 h-8 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 font-bold" @click="showCreateModal = false">&times;</button>
            </div>
          </div>

          <div :class="showOrderPreview ? 'grid lg:grid-cols-12 gap-6 items-start' : ''">
          <form class="space-y-5" :class="showOrderPreview ? 'lg:col-span-7' : ''" @submit.prevent="submitOrder">
            <!-- 1. Couple Info -->
            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3.5">
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-800 kh-text">
                1. ព័ត៌មានគូស្វាមីភរិយា &bull; Groom &amp; Bride
              </h3>
              <div class="grid sm:grid-cols-2 gap-3.5">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Groom Name (ឈ្មោះកូនកម្លោះ) *</label>
                  <input v-model="orderForm.weddingDetails.groomName" required placeholder="e.g. សុខ ដារ៉ា" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Bride Name (ឈ្មោះកូនក្រមុំ) *</label>
                  <input v-model="orderForm.weddingDetails.brideName" required placeholder="e.g. ចន្ទ្រា សុខា" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Event Title (ចំណងជើងកម្មវិធី) *</label>
                  <input v-model="orderForm.title" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
              </div>
            </div>

            <!-- 2. Parents Info -->
            <div class="rounded-2xl bg-amber-50/60 border border-amber-200/80 p-4 space-y-3.5">
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-900 kh-text">
                2. ព័ត៌មានមាតាបិតាទាំងសងខាង &bull; Parents Information
              </h3>
              <div class="grid sm:grid-cols-2 gap-4">
                <!-- Groom's Parents -->
                <div class="space-y-3 bg-white rounded-xl p-3.5 border border-amber-200/70">
                  <div class="text-xs font-extrabold text-amber-800 kh-text">មាតាបិតាកូនកម្លោះ (Groom's Parents)</div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Father Name (ឪពុក កូនកម្លោះ)</label>
                    <input v-model="orderForm.weddingDetails.groomFather" placeholder="លោក ..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Mother Name (ម្តាយ កូនកម្លោះ)</label>
                    <input v-model="orderForm.weddingDetails.groomMother" placeholder="លោកស្រី ..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
                  </div>
                </div>

                <!-- Bride's Parents -->
                <div class="space-y-3 bg-white rounded-xl p-3.5 border border-amber-200/70">
                  <div class="text-xs font-extrabold text-amber-800 kh-text">មាតាបិតាកូនក្រមុំ (Bride's Parents)</div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Father Name (ឪពុក កូនក្រមុំ)</label>
                    <input v-model="orderForm.weddingDetails.brideFather" placeholder="លោក ..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 kh-text">Mother Name (ម្តាយ កូនក្រមុំ)</label>
                    <input v-model="orderForm.weddingDetails.brideMother" placeholder="លោកស្រី ..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm kh-text" />
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Ceremony Date & Location -->
            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3.5">
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-800 kh-text">
                3. កាលបរិច្ឆេទ និងទីតាំងកម្មវិធី &bull; Date of Ceremony &amp; Location
              </h3>
              <div class="grid sm:grid-cols-2 gap-3.5">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Ceremony Date &amp; Time *</label>
                  <input v-model="orderForm.eventDate" type="datetime-local" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Ceremony Date Text (ថ្ងៃខែឆ្នាំពិធី)</label>
                  <input v-model="orderForm.weddingDetails.ceremonyDateKh" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Venue Name (ទីតាំងកម្មវិធី) *</label>
                  <input v-model="orderForm.venueName" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Full Location Address (អាសយដ្ឋាន)</label>
                  <input v-model="orderForm.venueAddress" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1">Google Maps Link</label>
                  <input v-model="orderForm.mapUrl" type="url" placeholder="https://maps.google.com/?q=..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm" />
                </div>
              </div>
            </div>

            <!-- 4. Template & Formal Greeting -->
            <div class="grid sm:grid-cols-2 gap-3.5">
              <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Select Invitation Template</label>
                <select v-model="orderForm.templateId" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm">
                  <option v-for="t in templates" :key="t.id" :value="t.id">{{ t.name }} ({{ t.category }})</option>
                </select>
              </div>
              <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1 kh-text">Formal Invitation Text (ខ្លឹមសារគោរពអញ្ជើញ)</label>
                <textarea v-model="orderForm.greetingText" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm kh-text" />
              </div>
            </div>

            <!-- 5. Replace Template Photos (Memory / Pre-Wedding Upload) -->
            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-800 kh-text">
                    5. ប្តូររូបភាពក្នុងធៀប &bull; Replace Template Photos
                  </h3>
                  <p class="text-[11px] text-slate-500">
                    Your uploaded photos directly replace the template's sample images: #1 Hero Cover, #2 Love Story, Last Closing, and all Gallery cards.
                  </p>
                </div>
                <label class="px-4 py-2 rounded-xl text-xs font-bold bg-blue-700 text-white hover:bg-blue-800 cursor-pointer shadow-sm">
                  {{ uploadingMemory ? `Uploading ${uploadProgressText}...` : '+ Upload & Replace Photos' }}
                  <input
                    type="file"
                    accept="image/*"
                    multiple
                    class="hidden"
                    @change="onUploadMemoryPhotos"
                  />
                </label>
              </div>

              <div v-if="orderForm.galleryImages.length" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div
                  v-for="(imgUrl, idx) in orderForm.galleryImages"
                  :key="idx"
                  class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm flex flex-col"
                >
                  <div class="relative aspect-[4/3] bg-slate-100">
                    <img :src="imgUrl" alt="Template replacement photo" class="w-full h-full object-cover" />
                    <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-md bg-slate-900/80 text-white text-[10px] font-bold backdrop-blur-sm">
                      {{ getPhotoSlotLabel(idx, orderForm.galleryImages.length) }}
                    </span>
                    <button
                      type="button"
                      title="Remove photo"
                      class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-red-600 text-white text-xs font-bold shadow hover:bg-red-700"
                      @click="removeOrderPhoto(idx)"
                    >
                      &times;
                    </button>
                    <div v-if="orderForm.galleryImages.length > 1" class="absolute bottom-1.5 inset-x-1.5 flex items-center justify-between gap-1">
                      <button
                        type="button"
                        :disabled="idx === 0"
                        class="px-2 py-0.5 rounded-md bg-white/90 text-slate-800 text-[10px] font-bold shadow disabled:opacity-40 hover:bg-white"
                        @click="moveOrderPhoto(idx, -1)"
                      >
                        &larr;
                      </button>
                      <button
                        type="button"
                        :disabled="idx === orderForm.galleryImages.length - 1"
                        class="px-2 py-0.5 rounded-md bg-white/90 text-slate-800 text-[10px] font-bold shadow disabled:opacity-40 hover:bg-white"
                        @click="moveOrderPhoto(idx, 1)"
                      >
                        &rarr;
                      </button>
                    </div>
                  </div>
                  <div v-if="orderForm.weddingDetails.photoMoments[idx]" class="p-2.5 space-y-1.5 bg-white">
                    <input
                      v-model="orderForm.weddingDetails.photoMoments[idx].title"
                      type="text"
                      :placeholder="`Moment ${idx + 1} title (e.g. First Met / Pre-Wedding)`"
                      class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold kh-text focus:outline-none focus:ring-1 focus:ring-blue-500"
                    />
                    <input
                      v-model="orderForm.weddingDetails.photoMoments[idx].caption"
                      type="text"
                      placeholder="Short story or caption for this photo..."
                      class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-[11px] kh-text text-slate-600 focus:outline-none focus:ring-1 focus:ring-blue-500"
                    />
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-4 rounded-xl border border-dashed border-slate-300 text-xs text-slate-400">
                No custom photos uploaded yet — template sample photos will be shown until you upload yours here or in Edit / Media.
              </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
              <button type="button" class="px-4 py-2.5 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100" @click="showCreateModal = false">
                Cancel
              </button>
              <button type="submit" :disabled="creatingOrder" class="px-6 py-2.5 rounded-xl text-sm font-bold bg-blue-700 text-white hover:bg-blue-800 disabled:opacity-50 shadow-sm">
                {{ creatingOrder ? 'Creating...' : 'Create Invitation Order' }}
              </button>
            </div>
          </form>

          <!-- Live Mobile Card Preview Pane -->
          <div v-if="showOrderPreview && selectedOrderTemplate" class="lg:col-span-5 lg:sticky lg:top-0">
            <div class="rounded-2xl bg-slate-900 p-3 shadow-xl">
              <div class="flex items-center justify-between px-2 pb-2 text-[11px] font-bold text-slate-300">
                <span>Live Mobile Preview</span>
                <span class="text-amber-300 truncate max-w-[180px]">{{ selectedOrderTemplate.name }}</span>
              </div>
              <div class="rounded-2xl overflow-hidden bg-white h-[560px]">
                <iframe
                  v-if="orderLivePreviewUrl"
                  :key="orderLivePreviewUrl"
                  :src="orderLivePreviewUrl"
                  title="Live Invitation Preview"
                  class="w-full h-full border-0"
                />
                <div v-else class="h-full overflow-y-auto">
                  <InvitationCardRenderer
                    :config="selectedOrderTemplate.uiConfig"
                    :event-title="orderForm.title"
                    :host-line="orderForm.hostLine"
                    :event-date="orderForm.eventDate"
                    :venue-name="orderForm.venueName"
                    :venue-address="orderForm.venueAddress"
                    :greeting-text="orderForm.greetingText"
                    :wedding-details="orderForm.weddingDetails"
                    :gallery-images="orderForm.galleryImages"
                    guest-display-name="លោក / លោកស្រី ភ្ញៀវកិត្តិយស"
                    :compact="true"
                  />
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import type { InvitationEvent, InvitationTemplate, User } from '~/types/invitation'

interface EventWithStats extends InvitationEvent {
  templateName: string
  stats: { total: number; sent: number; opened: number; attending: number }
}

useHead({ title: 'Me — My Orders & Events | DG Invitation' })

const route = useRoute()
const { user, fetchUser } = useAuth()
if (import.meta.server) {
  await fetchUser()
}

const activeTab = ref<'orders' | 'profile'>('orders')
const orderSearch = ref('')
const events = ref<EventWithStats[]>([])
const templates = ref<InvitationTemplate[]>([])
const toast = ref('')
const errorMsg = ref('')

const profileForm = reactive({
  name: user.value?.name || '',
  phone: user.value?.phone || ''
})
const savingProfile = ref(false)

const passwordForm = reactive({
  currentPassword: '',
  newPassword: '',
  confirmPassword: ''
})
const savingPassword = ref(false)

const filteredEvents = computed(() => {
  const q = orderSearch.value.trim().toLowerCase()
  if (!q) return events.value
  return events.value.filter(ev =>
    ev.title.toLowerCase().includes(q) ||
    ev.hostLine.toLowerCase().includes(q) ||
    ev.venueName.toLowerCase().includes(q) ||
    ev.templateName.toLowerCase().includes(q)
  )
})

const showCreateModal = ref(false)
const showOrderPreview = ref(false)
const creatingOrder = ref(false)
const uploadingMemory = ref(false)
const uploadProgressText = ref('')
const { uploadMultipleImages } = useImageUpload()
const paymentOrders = ref<any[]>([])
const checkoutOpen = ref(false)
const checkoutEvent = ref<{ id: string | number; title: string; slug: string } | null>(null)

function openCheckout(ev: EventWithStats) {
  checkoutEvent.value = { id: ev.id, title: ev.title, slug: ev.slug }
  checkoutOpen.value = true
}

async function onPaymentSubmitted() {
  toast.value = 'KHQR payment slip submitted! Admin will approve and unlock your invitation shortly.'
  await loadData()
}
const orderForm = reactive({
  title: 'ពិធីសិរីមង្គលអាពាហ៍ពិពាហ៍ សុខ ដារ៉ា & ចន្ទ្រា សុខា',
  hostLine: 'សុខ ដារ៉ា & ចន្ទ្រា សុខា',
  eventDate: '2026-12-27T17:00',
  venueName: 'មជ្ឈមណ្ឌលកោះពេជ្រ (Grand Ballroom, Koh Pich)',
  venueAddress: 'សង្កាត់ទន្លេបាសាក់ ខណ្ឌចំការមន រាជធានីភ្នំពេញ',
  mapUrl: 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh',
  greetingText: 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ ឯកឧត្តម លោកជំទាវ អ្នកឧកញ៉ា លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមជាអធិបតី និងជាភ្ញៀវកិត្តិយស ដើម្បីប្រសិទ្ធពរជ័យ សិរីមង្គល វិបុលសុខ មហាប្រសើរ ក្នុងពិធីមង្គលការកូនប្រុស កូនស្រី របស់យើងខ្ញុំ។',
  templateId: '',
  galleryImages: [] as string[],
  weddingDetails: {
    groomName: 'សុខ ដារ៉ា',
    brideName: 'ចន្ទ្រា សុខា',
    groomFather: 'លោក សុខ សំណាង',
    groomMother: 'លោកស្រី ផាន់ ម៉ាលី',
    brideFather: 'លោក លី សុវណ្ណ',
    brideMother: 'លោកស្រី គឹម សុភា',
    ceremonyDateKh: 'ថ្ងៃអាទិត្យ ទី២៧ ខែធ្នូ ឆ្នាំ២០២៦ • ម៉ោង ៥:០០ ល្ងាច',
    photoMoments: [] as Array<{ title: string; caption: string }>
  }
})

const selectedOrderTemplate = computed(() => {
  return templates.value.find(t => t.id === orderForm.templateId) || templates.value[0] || null
})

const orderLivePreviewUrl = computed(() => {
  const url = selectedOrderTemplate.value?.uiConfig?.customHtmlUrl
  if (!url) return ''
  const q = new URLSearchParams()
  q.set('guest', 'លោក / លោកស្រី ភ្ញៀវកិត្តិយស')
  const host = [orderForm.weddingDetails.groomName, orderForm.weddingDetails.brideName].filter(Boolean).join(' & ') || orderForm.hostLine
  if (host) q.set('host', host)
  if (orderForm.venueName) q.set('venue', orderForm.venueName)
  if (orderForm.weddingDetails.ceremonyDateKh) q.set('date', orderForm.weddingDetails.ceremonyDateKh)
  if (orderForm.weddingDetails.groomFather) q.set('gf', orderForm.weddingDetails.groomFather)
  if (orderForm.weddingDetails.groomMother) q.set('gm', orderForm.weddingDetails.groomMother)
  if (orderForm.weddingDetails.brideFather) q.set('bf', orderForm.weddingDetails.brideFather)
  if (orderForm.weddingDetails.brideMother) q.set('bm', orderForm.weddingDetails.brideMother)
  if (orderForm.galleryImages.length) q.set('gallery', orderForm.galleryImages.join(','))
  if (orderForm.weddingDetails.photoMoments.length) {
    q.set('moments', JSON.stringify(orderForm.weddingDetails.photoMoments.map(m => ({ t: m.title || '', c: m.caption || '' }))))
  }
  return `${url}?${q.toString()}`
})

const userInitials = computed(() => {
  const n = user.value?.name || 'U'
  return n.slice(0, 2).toUpperCase()
})

const totals = computed(() => {
  return events.value.reduce(
    (acc, ev) => {
      acc.guests += ev.stats.total
      acc.sent += ev.stats.sent
      acc.attending += ev.stats.attending
      return acc
    },
    { guests: 0, sent: 0, attending: 0 }
  )
})

async function loadData() {
  if (!user.value) return
  try {
    const headers = import.meta.server ? useRequestHeaders(['cookie']) : undefined
    const [evRes, tplRes, ordRes] = await Promise.all([
      $fetch<{ events: EventWithStats[] }>('/api/events', { headers }),
      $fetch<{ templates: InvitationTemplate[] }>('/api/templates', { headers }),
      $fetch<{ orders: any[] }>('/api/orders', { headers }).catch(() => ({ orders: [] }))
    ])
    events.value = evRes.events || []
    templates.value = tplRes.templates || []
    paymentOrders.value = ordRes.orders || []
    if (!orderForm.templateId && templates.value.length) {
      orderForm.templateId = templates.value[0].id
    }
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to load orders.'
  }
}

function openCreateOrder(preselectTemplateId?: string) {
  orderForm.title = 'ពិធីសិរីមង្គលអាពាហ៍ពិពាហ៍ សុខ ដារ៉ា & ចន្ទ្រា សុខា'
  orderForm.hostLine = 'សុខ ដារ៉ា & ចន្ទ្រា សុខា'
  orderForm.eventDate = '2026-12-27T17:00'
  orderForm.venueName = 'មជ្ឈមណ្ឌលកោះពេជ្រ (Grand Ballroom, Koh Pich)'
  orderForm.venueAddress = 'សង្កាត់ទន្លេបាសាក់ ខណ្ឌចំការមន រាជធានីភ្នំពេញ'
  orderForm.mapUrl = 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh'
  orderForm.greetingText = 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ ឯកឧត្តម លោកជំទាវ អ្នកឧកញ៉ា លោក លោកស្រី អ្នកនាងកញ្ញា ចូលរួមជាអធិបតី និងជាភ្ញៀវកិត្តិយស ដើម្បីប្រសិទ្ធពរជ័យ សិរីមង្គល វិបុលសុខ មហាប្រសើរ ក្នុងពិធីមង្គលការកូនប្រុស កូនស្រី របស់យើងខ្ញុំ។'
  orderForm.weddingDetails = {
    groomName: 'សុខ ដារ៉ា',
    brideName: 'ចន្ទ្រា សុខា',
    groomFather: 'លោក សុខ សំណាង',
    groomMother: 'លោកស្រី ផាន់ ម៉ាលី',
    brideFather: 'លោក លី សុវណ្ណ',
    brideMother: 'លោកស្រី គឹម សុភា',
    ceremonyDateKh: 'ថ្ងៃអាទិត្យ ទី២៧ ខែធ្នូ ឆ្នាំ២០២៦ • ម៉ោង ៥:០០ ល្ងាច',
    photoMoments: []
  }
  orderForm.templateId = preselectTemplateId || templates.value[0]?.id || ''
  orderForm.galleryImages = []
  showCreateModal.value = true
}

async function onUploadMemoryPhotos(e: Event) {
  const input = e.target as HTMLInputElement
  const files = Array.from(input.files || [])
  if (!files.length) return
  uploadingMemory.value = true
  uploadProgressText.value = `1 / ${files.length}`
  errorMsg.value = ''
  try {
    const { urls, failedCount, lastError } = await uploadMultipleImages(files, (curr, total) => {
      uploadProgressText.value = `${curr} / ${total}`
    })
    for (const url of urls) {
      const nextNum = orderForm.galleryImages.length + 1
      orderForm.galleryImages.push(url)
      orderForm.weddingDetails.photoMoments.push({ title: `Moment ${nextNum}`, caption: '' })
    }
    if (failedCount > 0) {
      errorMsg.value = `Uploaded ${urls.length} of ${files.length} photos (${failedCount} failed: ${lastError}).`
    }
  } finally {
    uploadingMemory.value = false
    uploadProgressText.value = ''
    input.value = ''
  }
}

async function submitOrder() {
  creatingOrder.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    const groom = orderForm.weddingDetails.groomName.trim()
    const bride = orderForm.weddingDetails.brideName.trim()
    const hostLine = groom && bride ? `${groom} & ${bride}` : (orderForm.hostLine || user.value?.name || '')

    await $fetch('/api/events', {
      method: 'POST',
      body: {
        ...orderForm,
        hostLine
      }
    })
    showCreateModal.value = false
    toast.value = 'New invitation order created!'
    await loadData()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to create order.'
  } finally {
    creatingOrder.value = false
  }
}

function getPhotoSlotLabel(idx: number, total: number) {
  if (idx === 0) return '1. Hero Cover'
  if (idx === 1) return '2. Love Story'
  if (idx === total - 1 && total > 2) return `${idx + 1}. Closing`
  return `${idx + 1}. Gallery`
}

function removeOrderPhoto(idx: number) {
  orderForm.galleryImages.splice(idx, 1)
  orderForm.weddingDetails.photoMoments.splice(idx, 1)
}

function moveOrderPhoto(idx: number, delta: number) {
  const target = idx + delta
  if (target < 0 || target >= orderForm.galleryImages.length) return
  const list = orderForm.galleryImages
  const tmp = list[idx]
  list[idx] = list[target]
  list[target] = tmp
  const moments = orderForm.weddingDetails.photoMoments
  if (moments[idx] && moments[target]) {
    const mTmp = moments[idx]
    moments[idx] = moments[target]
    moments[target] = mTmp
  }
}

const reqUrl = useRequestURL()
async function copyOrderLink(ev: EventWithStats) {
  const url = `${reqUrl.origin}/i/${ev.slug}`
  try {
    await navigator.clipboard.writeText(url)
    toast.value = `Copied link for "${ev.title}"!`
  } catch {
    toast.value = url
  }
}

async function deleteOrder(ev: EventWithStats) {
  if (!confirm(`Delete order "${ev.title}" and all its guests?`)) return
  toast.value = ''
  errorMsg.value = ''
  try {
    await $fetch(`/api/events/${ev.id}`, { method: 'DELETE' })
    toast.value = 'Order deleted.'
    await loadData()
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to delete order.'
  }
}

async function saveProfile() {
  savingProfile.value = true
  toast.value = ''
  errorMsg.value = ''
  try {
    const res = await $fetch<{ user: User }>('/api/auth/me', {
      method: 'PUT',
      body: profileForm
    })
    user.value = res.user
    toast.value = 'Profile updated successfully.'
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || 'Failed to update profile.'
  } finally {
    savingProfile.value = false
  }
}

async function savePassword() {
  toast.value = ''
  errorMsg.value = ''
  if (passwordForm.newPassword !== passwordForm.confirmPassword) {
    errorMsg.value = 'New password and confirmation do not match.'
    return
  }
  savingPassword.value = true
  try {
    await $fetch('/api/auth/password', {
      method: 'PUT',
      body: {
        currentPassword: passwordForm.currentPassword,
        newPassword: passwordForm.newPassword
      }
    })
    passwordForm.currentPassword = ''
    passwordForm.newPassword = ''
    passwordForm.confirmPassword = ''
    toast.value = 'Password updated successfully.'
  } catch (err: any) {
    errorMsg.value = err?.data?.statusMessage || err?.data?.message || 'Failed to update password.'
  } finally {
    savingPassword.value = false
  }
}

if (import.meta.server) {
  await loadData()
} else {
  onMounted(async () => {
    await fetchUser()
    await loadData()
    if (route.query.create === '1' && user.value) {
      openCreateOrder(route.query.template ? String(route.query.template) : undefined)
    }
  })
}
</script>
