<template>
  <!-- Dedicated Native Nuxt Component: Turquoise Lovebird Classic Card -->
  <TurquoiseLovebirdCard
    v-if="config.themeStyle === 'turquoise-lovebird'"
    :config="config"
    :event-title="eventTitle"
    :host-line="hostLine"
    :wedding-details="weddingDetails"
    :guest-display-name="guestDisplayName"
    :event-date="eventDate"
    :venue-name="venueName"
    :venue-address="venueAddress"
    :map-url="mapUrl"
    :greeting-text="greetingText"
    :schedule="schedule"
    :khqr-gift="khqrGift"
    :gallery-images="galleryImages"
    :compact="compact"
  >
    <template #rsvp>
      <slot name="rsvp" />
    </template>
  </TurquoiseLovebirdCard>

  <div
    v-else
    class="w-full overflow-hidden relative transition-all duration-500"
    :class="[
      compact ? 'rounded-[28px] border-[6px] border-slate-900 shadow-2xl' : 'min-h-screen',
      isDarkTheme ? 'silk-damask-overlay' : ''
    ]"
    :style="rootStyle"
  >
    <!-- Ambient Falling Particles (Deterministic positions for zero SSR hydration mismatch) -->
    <div
      v-if="particleGlyph"
      class="pointer-events-none absolute inset-0 z-10 overflow-hidden"
      aria-hidden="true"
    >
      <span
        v-for="p in particles"
        :key="p.id"
        class="falling-particle"
        :style="{
          left: p.left,
          fontSize: p.size,
          animationDuration: p.duration,
          animationDelay: p.delay,
          color: particleColor
        }"
      >{{ particleGlyph }}</span>
    </div>

    <!-- Opening Golden Confetti / Petal Burst -->
    <div v-if="showBurst" class="pointer-events-none fixed inset-0 z-50 overflow-hidden" aria-hidden="true">
      <span
        v-for="b in burstParticles"
        :key="b.id"
        class="burst-particle font-bold"
        :style="{
          '--bx': b.x,
          '--by': b.y,
          '--br': b.r,
          fontSize: b.size,
          color: b.color
        }"
      >{{ b.glyph }}</span>
    </div>

    <!-- Persistent Background Audio (autoplay triggered on Open tap gesture) -->
    <audio v-if="bgMusicUrl" ref="audioRef" :src="bgMusicUrl" loop class="hidden" />

    <!-- =================================================================
         1. COVER: 3D DOUBLE PALACE DOORS (coverEffect === '3d-door')
         ================================================================= -->
    <div
      v-if="config.sections.envelopeIntro && !opened && effectiveCover === '3d-door'"
      class="relative flex items-center justify-center overflow-hidden select-none"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="{ backgroundColor: config.colors.background }"
    >
      <!-- Revealed Couple Hero Photo & Welcome Behind the 3D Doors -->
      <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6">
        <img
          v-if="effectiveHeroImage"
          :src="effectiveHeroImage"
          :alt="`${hostLine} cover`"
          class="absolute inset-0 w-full h-full object-cover transition-transform duration-1000"
          :class="doorOpening ? 'scale-105' : 'scale-115 blur-[2px]'"
        />
        <div
          class="absolute inset-0"
          :style="{ background: `linear-gradient(180deg, ${config.colors.background}75 0%, ${config.colors.background}D8 100%)` }"
        />
        <div
          class="absolute inset-0 pointer-events-none transition-opacity duration-700"
          :class="doorOpening ? 'opacity-100' : 'opacity-0'"
          style="background: radial-gradient(circle at 50% 45%, rgba(251,191,36,0.5) 0%, transparent 65%);"
        />
        <div class="relative z-10 text-white space-y-2 transition-all duration-700" :class="doorOpening ? 'opacity-100 translate-y-0' : 'opacity-50 translate-y-3'">
          <KhmerOrnament kind="lotus" :color="goldAccent" :size="68" class="mx-auto" />
          <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-200 font-moulpali">
            {{ config.coverBadgeText }}
          </div>
          <h1
            class="font-bold leading-snug drop-shadow-lg gold-calligraphy"
            :class="compact ? 'text-2xl' : 'text-4xl'"
            :style="{ fontFamily: headingFontFamily }"
          >
            {{ hostLine }}
          </h1>
          <p class="text-xs sm:text-sm text-amber-100/90 kh-text">{{ guestDisplayName }}</p>
        </div>
      </div>

      <!-- 3D Perspective Double-Door Stage -->
      <div
        class="door-3d-stage absolute inset-0 z-20 flex cursor-pointer"
        @click="triggerCoverOpen(1150)"
      >
        <!-- Left 3D Palace Door -->
        <div
          class="door-panel door-panel-left w-1/2 h-full relative flex items-center justify-end pr-3 border-r-2 shadow-2xl silk-damask-overlay"
          :class="{ 'door-open-left': doorOpening }"
          :style="{
            background: `linear-gradient(135deg, ${config.colors.background} 0%, ${config.colors.accent} 100%)`,
            borderColor: goldAccent
          }"
        >
          <div class="absolute inset-3 sm:inset-5 rounded-l-2xl border-2 pointer-events-none opacity-80" :style="{ borderColor: goldAccent }" />
          <div class="absolute inset-6 sm:inset-9 rounded-l-xl border pointer-events-none opacity-45" :style="{ borderColor: goldAccent }" />
          <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="absolute top-3 left-3 opacity-85" />
          <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="absolute bottom-3 left-3 -rotate-90 opacity-85" />
          <div class="w-3.5 h-16 rounded-full shadow-xl border" :style="{ backgroundColor: goldAccent, borderColor: '#FFF7D6' }" />
        </div>

        <!-- Right 3D Palace Door -->
        <div
          class="door-panel door-panel-right w-1/2 h-full relative flex items-center justify-start pl-3 border-l-2 shadow-2xl silk-damask-overlay"
          :class="{ 'door-open-right': doorOpening }"
          :style="{
            background: `linear-gradient(225deg, ${config.colors.background} 0%, ${config.colors.accent} 100%)`,
            borderColor: goldAccent
          }"
        >
          <div class="absolute inset-3 sm:inset-5 rounded-r-2xl border-2 pointer-events-none opacity-80" :style="{ borderColor: goldAccent }" />
          <div class="absolute inset-6 sm:inset-9 rounded-r-xl border pointer-events-none opacity-45" :style="{ borderColor: goldAccent }" />
          <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="absolute top-3 right-3 rotate-90 opacity-85" />
          <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="absolute bottom-3 right-3 rotate-180 opacity-85" />
          <div class="w-3.5 h-16 rounded-full shadow-xl border" :style="{ backgroundColor: goldAccent, borderColor: '#FFF7D6' }" />
        </div>

        <!-- Center Floating Royal Door Crest & Open CTA -->
        <div
          class="absolute inset-0 z-30 flex flex-col items-center justify-center text-center px-6 transition-all duration-500"
          :class="doorOpening ? 'opacity-0 scale-110 pointer-events-none' : 'opacity-100 scale-100'"
        >
          <div
            class="w-32 h-32 sm:w-36 sm:h-36 rounded-full flex flex-col items-center justify-center shadow-2xl border-[3px] mb-5 wax-seal-breathe"
            :style="{
              background: isDarkTheme
                ? `radial-gradient(circle at 50% 35%, ${config.colors.accent} 0%, ${config.colors.background} 100%)`
                : config.colors.surface,
              borderColor: goldAccent
            }"
          >
            <KhmerOrnament kind="lotus" :color="goldAccent" :size="76" />
            <span
              class="text-[11px] font-moul mt-1"
              :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }"
            >
              បើកទ្វារ
            </span>
          </div>

          <div
            class="rounded-2xl px-5 py-3.5 mb-5 border backdrop-blur-md shadow-xl max-w-xs w-full"
            :style="{
              backgroundColor: `${config.colors.background}DF`,
              borderColor: `${goldAccent}90`,
              color: '#FFFFFF'
            }"
          >
            <div class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-200 mb-1 kh-text">
              សូមគោរពអញ្ជើញ &bull; CORDIALLY INVITING
            </div>
            <div class="text-base sm:text-lg font-bold font-moulpali text-amber-50">
              {{ guestDisplayName }}
            </div>
          </div>

          <button
            type="button"
            class="inv-open-pulse px-7 py-3 rounded-full font-bold text-sm text-slate-950 shadow-2xl border border-amber-100/80 transition hover:brightness-110 kh-text"
            :style="{ backgroundColor: goldAccent }"
            @click.stop="triggerCoverOpen(1150)"
          >
            {{ shortBtnLabel(config.ctaButtonText) || 'បើកទ្វារធៀបអញ្ជើញ' }}
          </button>
        </div>
      </div>
    </div>

    <!-- =================================================================
         2. COVER: OCEAN / SILK CURTAIN & SATIN RIBBON (curtain-ribbon)
         ================================================================= -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened && effectiveCover === 'curtain-ribbon'"
      class="relative flex items-center justify-center overflow-hidden select-none cursor-pointer"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="{ backgroundColor: config.colors.background }"
      @click="triggerCoverOpen(1050)"
    >
      <!-- Center Vertical Photo Peek -->
      <img
        v-if="effectiveHeroImage"
        :src="effectiveHeroImage"
        :alt="hostLine"
        class="absolute inset-0 w-full h-full object-cover opacity-35"
      />
      <!-- Left Silk Curtain -->
      <div
        class="curtain-half absolute inset-y-0 left-0 w-1/2 transition-transform duration-1000 ease-in-out shadow-2xl"
        :class="doorOpening ? '-translate-x-full' : 'translate-x-0'"
        :style="{ background: `linear-gradient(90deg, ${config.colors.accent} 0%, ${config.colors.primary} 65%, ${config.colors.accent} 100%)` }"
      >
        <div class="absolute inset-y-0 right-0 w-2 bg-white/40" />
        <div class="absolute inset-0 opacity-20" style="background: repeating-linear-gradient(90deg, rgba(255,255,255,0.22) 0px, transparent 14px, rgba(0,0,0,0.16) 28px);" />
      </div>
      <!-- Right Silk Curtain -->
      <div
        class="curtain-half absolute inset-y-0 right-0 w-1/2 transition-transform duration-1000 ease-in-out shadow-2xl"
        :class="doorOpening ? 'translate-x-full' : 'translate-x-0'"
        :style="{ background: `linear-gradient(270deg, ${config.colors.accent} 0%, ${config.colors.primary} 65%, ${config.colors.accent} 100%)` }"
      >
        <div class="absolute inset-y-0 left-0 w-2 bg-white/40" />
        <div class="absolute inset-0 opacity-20" style="background: repeating-linear-gradient(90deg, rgba(255,255,255,0.22) 0px, transparent 14px, rgba(0,0,0,0.16) 28px);" />
      </div>

      <!-- Vertical Center Satin Ribbon -->
      <div
        class="absolute inset-y-0 left-1/2 -translate-x-1/2 w-5 transition-opacity duration-500 shadow-lg"
        :class="doorOpening ? 'opacity-0' : 'opacity-100'"
        :style="{ background: 'linear-gradient(90deg, #e2e8f0, #ffffff, #cbd5e1)' }"
      />

      <!-- Center Ribbon Bow Seal -->
      <div
        class="relative z-20 flex flex-col items-center text-center px-6 transition-all duration-500"
        :class="doorOpening ? 'opacity-0 scale-110' : 'opacity-100'"
      >
        <div class="w-24 h-24 rounded-full bg-white shadow-2xl border-4 flex flex-col items-center justify-center mb-5 wax-seal-breathe" :style="{ borderColor: config.colors.primary }">
          <span class="text-xs font-extrabold tracking-widest" :style="{ color: config.colors.accent }">{{ monogram }}</span>
          <span class="text-[10px] font-bold kh-text" :style="{ color: config.colors.primary }">បើក</span>
        </div>
        <div class="rounded-2xl bg-white/90 backdrop-blur px-6 py-4 shadow-xl border border-white max-w-xs w-full mb-4">
          <div class="text-[10px] font-bold uppercase tracking-[0.16em] mb-1" :style="{ color: config.colors.primary }">
            {{ shortBadge }}
          </div>
          <div class="text-2xl font-script-en mb-1" :style="{ color: config.colors.accent }">{{ hostLine }}</div>
          <div class="text-xs font-bold kh-text text-slate-600">{{ guestDisplayName }}</div>
        </div>
        <button
          type="button"
          class="inv-open-pulse px-6 py-2.5 rounded-full text-xs font-bold text-white shadow-xl kh-text"
          :style="{ backgroundColor: config.colors.accent }"
          @click.stop="triggerCoverOpen(1050)"
        >
          {{ config.ctaButtonText || 'ទាញបើកវាំងនន • Open Curtain' }}
        </button>
      </div>
    </div>

    <!-- =================================================================
         3. COVER: 3D BOOK-FLIP HARDCOVER FOLIO (coverEffect === 'book-flip')
         ================================================================= -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened && effectiveCover === 'book-flip'"
      class="relative flex items-center justify-center p-5 overflow-hidden book-flip-stage"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="{ backgroundColor: config.colors.background }"
    >
      <div
        class="relative w-full max-w-sm rounded-r-2xl rounded-l-md shadow-2xl overflow-hidden cursor-pointer book-cover-leaf border-2"
        :class="[compact ? 'min-h-[490px]' : 'min-h-[560px]', { 'book-cover-flipped': doorOpening }]"
        :style="{
          background: `linear-gradient(145deg, ${config.colors.accent} 0%, ${config.colors.background} 100%)`,
          borderColor: goldAccent
        }"
        @click="triggerCoverOpen(1050)"
      >
        <!-- Book Spine Crease -->
        <div class="absolute inset-y-0 left-0 w-6 pointer-events-none" style="background: linear-gradient(90deg, rgba(0,0,0,0.42) 0%, rgba(255,255,255,0.12) 45%, transparent 100%);" />
        <div class="absolute inset-4 rounded-xl border pointer-events-none opacity-65" :style="{ borderColor: goldAccent }" />
        <div class="relative z-10 h-full min-h-[490px] flex flex-col items-center justify-between text-center px-8 py-10 text-amber-50">
          <div>
            <KhmerOrnament kind="lotus" :color="goldAccent" :size="60" class="mx-auto mb-2" />
            <div class="text-[11px] font-moulpali tracking-wider text-amber-200">{{ shortBadge }}</div>
          </div>

          <div class="space-y-2">
            <div class="w-28 h-28 mx-auto rounded-full overflow-hidden border-2 shadow-xl" :style="{ borderColor: goldAccent }">
              <img v-if="effectiveHeroImage" :src="effectiveHeroImage" :alt="hostLine" class="w-full h-full object-cover" />
              <div v-else class="w-full h-full flex items-center justify-center font-moul text-xl" :style="{ backgroundColor: config.colors.background, color: goldAccent }">{{ monogram }}</div>
            </div>
            <h1 class="text-3xl font-bold gold-calligraphy pt-2" :style="{ fontFamily: headingFontFamily }">{{ hostLine }}</h1>
            <p class="text-xs opacity-85 kh-text">{{ formattedDateShort }}</p>
          </div>

          <div class="w-full space-y-3">
            <div class="rounded-xl px-4 py-2.5 border backdrop-blur-sm bg-black/25" :style="{ borderColor: `${goldAccent}66` }">
              <div class="text-[10px] uppercase tracking-wider text-amber-200/80 kh-text">ជូនចំពោះ</div>
              <div class="text-sm font-bold kh-text text-white">{{ guestDisplayName }}</div>
            </div>
            <button
              type="button"
              class="w-full py-2.5 rounded-full text-xs font-bold text-slate-950 shadow-lg inv-open-pulse kh-text"
              :style="{ backgroundColor: goldAccent }"
              @click.stop="triggerCoverOpen(1050)"
            >
              បើកសៀវភៅធៀប • Open Book
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- =================================================================
         3B. COVER: LUXURY 3D ENVELOPE FLAP (Couple Photo Rises Out on Open!)
         ================================================================= -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened && effectiveCover === 'envelope-flap'"
      class="relative flex items-center justify-center p-5 sm:p-6 overflow-hidden envelope-stage select-none cursor-pointer"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="{
        background: `radial-gradient(circle at 50% 35%, ${config.colors.surface} 0%, ${config.colors.primary}18 60%, ${config.colors.accent}22 100%)`
      }"
      @click="triggerCoverOpen(1450)"
    >
      <!-- Subtle Gold Corner Ornaments -->
      <div class="pointer-events-none">
        <KhmerOrnament kind="kbach-corner" color="#c99726" :size="48" class="absolute top-3 left-3 opacity-55" />
        <KhmerOrnament kind="kbach-corner" color="#c99726" :size="48" class="absolute top-3 right-3 rotate-90 opacity-55" />
        <KhmerOrnament kind="kbach-corner" color="#c99726" :size="48" class="absolute bottom-3 left-3 -rotate-90 opacity-55" />
        <KhmerOrnament kind="kbach-corner" color="#c99726" :size="48" class="absolute bottom-3 right-3 rotate-180 opacity-55" />
      </div>

      <div class="relative w-full max-w-xs sm:max-w-sm pt-44 pb-4">
        <!-- Envelope Back Wall (sits behind the rising photo card) -->
        <div
          class="absolute inset-x-0 bottom-4 h-64 rounded-b-2xl rounded-t-md z-0"
          :style="{ background: config.colors.accent }"
        />

        <!-- Rising Couple Photo Invitation Card (tucked inside envelope, glides UP & OUT when opened!) -->
        <div
          class="env-photo-letter absolute inset-x-3 bottom-8 rounded-2xl border-2 p-3.5 text-center shadow-2xl"
          :class="doorOpening ? 'env-photo-letter-out z-30' : 'env-photo-letter-in z-10'"
          :style="{
            backgroundColor: '#fffdf9',
            borderColor: '#d4af37',
            color: '#8d6310'
          }"
        >
          <!-- Couple Hero Portrait Image Rising Out of the Envelope -->
          <div
            v-if="effectiveHeroImage"
            class="mx-auto w-36 h-40 sm:w-40 sm:h-44 rounded-t-full rounded-b-xl overflow-hidden border-2 p-1 bg-white shadow-md mb-2"
            style="border-color: #d4af37;"
          >
            <img :src="effectiveHeroImage" :alt="hostLine" class="w-full h-full object-cover object-top rounded-t-full rounded-b-lg" />
          </div>
          <div class="text-[9px] font-bold uppercase tracking-[0.2em]" :style="{ color: config.colors.primary }">
            {{ shortBadge }}
          </div>
          <div
            class="text-xl sm:text-2xl font-bold leading-snug"
            style="background: linear-gradient(135deg, #9a6c0f 0%, #c99726 50%, #8f620d 100%); -webkit-background-clip: text; background-clip: text; color: transparent;"
            :style="{ fontFamily: headingFontFamily }"
          >
            {{ hostLine }}
          </div>
          <div class="text-[10px] font-semibold tracking-wider uppercase opacity-85 kh-text" style="color: #9a6c0f;">
            {{ formattedDateShort }}
          </div>
        </div>

        <!-- Triangular Animated Top Flap (flips open upward behind rising card!) -->
        <div
          class="env-top-flap absolute inset-x-0 bottom-[272px] translate-y-full h-24 pointer-events-none"
          :class="doorOpening ? 'env-top-flap-open z-10' : 'z-30'"
        >
          <svg viewBox="0 0 320 96" preserveAspectRatio="none" class="w-full h-full drop-shadow-md">
            <polygon points="0,0 320,0 160,90" :fill="config.colors.accent" stroke="#e5c158" stroke-width="2" />
          </svg>
          <!-- Metallic Royal Gold Wax Seal (fades cleanly as flap opens, never mirrors!) -->
          <div
            class="absolute left-1/2 -translate-x-1/2 bottom-0 translate-y-1/2 w-12 h-12 rounded-full border-2 border-amber-100 flex items-center justify-center text-xs font-serif font-extrabold text-amber-50 shadow-xl transition-opacity duration-200 wax-seal-breathe"
            :class="doorOpening ? 'opacity-0' : 'opacity-100'"
            style="background: radial-gradient(circle at 35% 30%, #f6d365 0%, #c99726 58%, #8f620d 100%);"
          >
            {{ monogram }}
          </div>
        </div>

        <!-- Front Satin Envelope Pocket (sits in front of tucked card, behind fully risen card) -->
        <div
          class="relative h-64 rounded-b-2xl rounded-t-md shadow-2xl border-2 overflow-hidden z-20 flex flex-col items-center justify-end pb-6 px-4"
          :style="{
            background: `linear-gradient(160deg, ${config.colors.accent} 0%, ${config.colors.primary} 100%)`,
            borderColor: '#e5c158'
          }"
        >
          <!-- Decorative Envelope Pocket V-Fold Highlight -->
          <svg viewBox="0 0 320 120" preserveAspectRatio="none" class="pointer-events-none absolute top-0 inset-x-0 w-full h-28 opacity-25">
            <polygon points="0,0 160,92 320,0 320,120 0,120" fill="#ffffff" />
          </svg>
          <!-- Inner Gold Stitch Accent -->
          <div class="pointer-events-none absolute inset-2 rounded-b-xl border border-amber-200/35" />

          <div class="relative z-10 text-[10px] uppercase tracking-[0.2em] text-amber-100 font-bold mb-1 kh-text">
            សូមគោរពអញ្ជើញ &bull; CORDIALLY INVITING
          </div>
          <div class="relative z-10 text-base font-bold font-moulpali text-white mb-3.5 px-3 truncate max-w-full drop-shadow-sm">
            {{ guestDisplayName }}
          </div>
          <button
            type="button"
            class="relative z-10 inv-open-pulse px-7 py-2.5 rounded-full text-xs font-bold text-white border border-amber-200/80 shadow-xl kh-text transition hover:brightness-110"
            style="background: linear-gradient(135deg, #d4af37 0%, #9a6c0f 100%);"
            @click.stop="triggerCoverOpen(1450)"
          >
            {{ shortBtnLabel(config.ctaButtonText) || 'បើកស្រោមសំបុត្រ' }}
          </button>
        </div>
      </div>
    </div>

    <!-- =================================================================
         4. COVER: WAX-SEAL ARCHED PHOTO (wax-seal / photo-arch)
         ================================================================= -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened && (effectiveCover === 'wax-seal' || effectiveCover === 'photo-arch')"
      class="relative flex flex-col items-center justify-center text-center px-6 py-10 overflow-hidden"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="coverCanvasStyle"
    >
      <div v-if="themeStyle === 'leaf'" class="pointer-events-none">
        <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="88" class="absolute top-0 left-0" />
        <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="88" class="absolute top-0 right-0 rotate-90" />
        <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="88" class="absolute bottom-0 left-0 -rotate-90" />
        <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="88" class="absolute bottom-0 right-0 rotate-180" />
      </div>
      <div v-else class="pointer-events-none">
        <KhmerOrnament kind="kbach-corner" :color="config.colors.primary" :size="58" class="absolute top-3 left-3 opacity-70" />
        <KhmerOrnament kind="kbach-corner" :color="config.colors.primary" :size="58" class="absolute top-3 right-3 rotate-90 opacity-70" />
        <KhmerOrnament kind="kbach-corner" :color="config.colors.primary" :size="58" class="absolute bottom-3 left-3 -rotate-90 opacity-70" />
        <KhmerOrnament kind="kbach-corner" :color="config.colors.primary" :size="58" class="absolute bottom-3 right-3 rotate-180 opacity-70" />
      </div>

      <div class="relative z-20 max-w-sm w-full space-y-4">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] kh-text" :style="{ color: config.colors.primary }">
          {{ config.coverBadgeText }}
        </p>

        <!-- Signature Tall Arch Photo Frame -->
        <div
          class="relative mx-auto w-56 h-72 sm:w-64 sm:h-80 rounded-t-full rounded-b-2xl overflow-hidden border-[3px] shadow-2xl p-1.5"
          :style="{ borderColor: config.colors.primary, backgroundColor: config.colors.surface }"
        >
          <img
            v-if="effectiveHeroImage"
            :src="effectiveHeroImage"
            :alt="hostLine"
            class="w-full h-full object-cover rounded-t-full rounded-b-xl"
          />
          <div v-else class="w-full h-full rounded-t-full rounded-b-xl flex items-center justify-center font-moul text-3xl" :style="{ backgroundColor: config.colors.background, color: config.colors.primary }">
            {{ monogram }}
          </div>

          <!-- Floating Wax Seal Button -->
          <button
            v-if="effectiveCover === 'wax-seal'"
            type="button"
            aria-label="Open invitation"
            class="absolute -bottom-0 left-1/2 -translate-x-1/2 mb-3 w-14 h-14 rounded-full shadow-2xl border-2 border-amber-100/80 flex items-center justify-center font-serif font-bold text-white text-sm wax-seal-breathe"
            :style="{ background: `radial-gradient(circle at 35% 30%, ${config.colors.primary}, ${config.colors.accent})` }"
            @click="triggerCoverOpen(380)"
          >
            {{ monogram.replace(' & ', '&') }}
          </button>
        </div>

        <h1
          class="text-3xl sm:text-4xl font-bold pt-1"
          :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent, fontFamily: headingFontFamily }"
        >
          {{ hostLine }}
        </h1>
        <p class="text-xs font-bold tracking-wider uppercase opacity-75" :style="{ color: coverTextColor }">
          {{ formattedDateShort }} &bull; {{ venueName }}
        </p>

        <div
          class="rounded-2xl px-5 py-3 border shadow-sm mx-auto"
          :style="innerCardStyle"
        >
          <div class="text-[10px] uppercase tracking-wider opacity-70 kh-text">សូមគោរពអញ្ជើញ</div>
          <div class="text-base font-bold font-moulpali" :style="{ color: isDarkTheme ? '#FEF3C7' : config.colors.accent }">
            {{ guestDisplayName }}
          </div>
        </div>

        <button
          type="button"
          class="inv-open-pulse w-full py-3.5 px-6 rounded-full font-bold text-sm shadow-xl transition hover:brightness-105 kh-text"
          :style="primaryButtonStyle"
          @click="triggerCoverOpen(380)"
        >
          {{ config.ctaButtonText || 'បើកលិខិតអញ្ជើញ' }}
        </button>
      </div>
    </div>

    <!-- =================================================================
         5. COVER: FULL-BLEED TEABKA.COM KHMER ROYAL SILK (standard)
         ================================================================= -->
    <div
      v-else-if="config.sections.envelopeIntro && !opened"
      class="relative flex flex-col items-center justify-center text-center px-6 py-12 overflow-hidden"
      :class="compact ? 'min-h-[580px]' : 'min-h-screen'"
      :style="coverCanvasStyle"
    >
      <!-- Full-Bleed Subtle Atmospheric Background Photo -->
      <img
        v-if="effectiveHeroImage"
        :src="effectiveHeroImage"
        :alt="hostLine"
        class="pointer-events-none absolute inset-0 w-full h-full object-cover transition-opacity"
        :class="isDarkTheme ? 'opacity-22 mix-blend-luminosity' : 'opacity-18'"
      />
      <div
        class="pointer-events-none absolute inset-0"
        :style="{
          background: isDarkTheme
            ? `radial-gradient(circle at 50% 35%, transparent 0%, ${config.colors.background}CC 65%, ${config.colors.background} 100%)`
            : `radial-gradient(circle at 50% 35%, ${config.colors.surface}90 0%, ${config.colors.background}E8 75%)`
        }"
      />

      <!-- Outer & Inner Ornate Hairline Double Frame -->
      <div class="pointer-events-none absolute inset-3 sm:inset-5 rounded-3xl border" :style="{ borderColor: `${goldAccent}55` }" />
      <div class="pointer-events-none absolute inset-4 sm:inset-6 rounded-[22px] border" :style="{ borderColor: `${goldAccent}28` }" />

      <!-- Corner Ornaments -->
      <KhmerOrnament
        :kind="themeStyle === 'leaf' ? 'leaf-corner' : 'kbach-corner'"
        :color="goldAccent"
        :size="56"
        class="pointer-events-none absolute top-3 left-3 opacity-85"
      />
      <KhmerOrnament
        :kind="themeStyle === 'leaf' ? 'leaf-corner' : 'kbach-corner'"
        :color="goldAccent"
        :size="56"
        class="pointer-events-none absolute top-3 right-3 rotate-90 opacity-85"
      />
      <KhmerOrnament
        :kind="themeStyle === 'leaf' ? 'leaf-corner' : 'kbach-corner'"
        :color="goldAccent"
        :size="56"
        class="pointer-events-none absolute bottom-3 left-3 -rotate-90 opacity-85"
      />
      <KhmerOrnament
        :kind="themeStyle === 'leaf' ? 'leaf-corner' : 'kbach-corner'"
        :color="goldAccent"
        :size="56"
        class="pointer-events-none absolute bottom-3 right-3 rotate-180 opacity-85"
      />

      <!-- Floating Full-Bleed Calligraphy Cover Content -->
      <div class="relative z-20 max-w-sm w-full space-y-4">
        <KhmerOrnament kind="lotus" :color="goldAccent" :size="82" class="mx-auto" />

        <p
          class="text-sm sm:text-base font-moul tracking-wide"
          :class="isDarkTheme ? 'gold-calligraphy' : ''"
          :style="isDarkTheme ? {} : { color: config.colors.primary }"
        >
          {{ shortBadge }}
        </p>

        <h1
          class="font-bold leading-snug py-1"
          :class="[compact ? 'text-3xl' : 'text-4xl', isDarkTheme ? 'gold-calligraphy' : '']"
          :style="{
            fontFamily: headingFontFamily,
            ...(isDarkTheme ? {} : { color: config.colors.accent })
          }"
        >
          {{ hostLine }}
        </h1>

        <KhmerOrnament kind="divider" :color="goldAccent" :size="160" class="mx-auto" />

        <!-- Guest Name Pill -->
        <div
          class="rounded-2xl px-5 py-3.5 border backdrop-blur-sm shadow-lg"
          :style="isDarkTheme
            ? { backgroundColor: 'rgba(0,0,0,0.32)', borderColor: `${goldAccent}65` }
            : { backgroundColor: `${config.colors.surface}E8`, borderColor: `${goldAccent}55` }"
        >
          <div class="text-[11px] uppercase tracking-widest opacity-80 kh-text mb-1" :style="{ color: coverTextColor }">
            សូមគោរពអញ្ជើញ
          </div>
          <div class="text-lg sm:text-xl font-bold font-moulpali" :style="{ color: isDarkTheme ? '#FEF3C7' : config.colors.accent }">
            {{ guestDisplayName }}
          </div>
        </div>

        <!-- Glowing Date & Venue -->
        <div class="space-y-1 text-xs sm:text-sm kh-text" :style="{ color: coverTextColor }">
          <div class="font-bold inv-date-glow inline-block px-4 py-1.5 rounded-full border" :style="{ borderColor: `${goldAccent}60`, backgroundColor: isDarkTheme ? 'rgba(0,0,0,0.28)' : config.colors.surface }">
            {{ weddingDetails?.ceremonyDateKh || formattedDateShort }}
          </div>
          <p class="opacity-85 pt-1">{{ venueName }}</p>
        </div>

        <button
          type="button"
          class="inv-open-pulse w-full py-3.5 px-6 rounded-full font-bold text-sm shadow-2xl transition hover:brightness-110 active:scale-[0.99] kh-text"
          :style="primaryButtonStyle"
          @click="triggerCoverOpen(380)"
        >
          {{ config.ctaButtonText || 'បើកលិខិតអញ្ជើញ (Open Invitation)' }}
        </button>
      </div>
    </div>

    <!-- =================================================================
         FULL OPENED INVITATION CONTENT (5 DISTINCT ARCHITECTURAL LAYOUTS!)
         ================================================================= -->
    <div v-else class="relative z-20 max-w-xl mx-auto px-4 sm:px-6 py-8 space-y-6">

      <!-- ===============================================================
           LAYOUT A: EDITORIAL CINEMA (Full-Bleed Edge-to-Edge Hero Photo)
           Bohemian Sunset, Amalfi, Coastal, Ocean Curtain, Book-Flip
           =============================================================== -->
      <template v-if="innerLayout === 'editorial-cinema'">
        <section class="relative -mx-4 sm:-mx-6 -mt-8 overflow-hidden shadow-2xl">
          <div class="relative h-[430px] sm:h-[490px] w-full bg-slate-900">
            <img
              v-if="effectiveHeroImage"
              :src="effectiveHeroImage"
              :alt="hostLine"
              class="w-full h-full object-cover object-center"
            />
            <div
              class="absolute inset-0"
              :style="{ background: `linear-gradient(180deg, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0.08) 42%, ${config.colors.accent}E8 100%)` }"
            />
            <!-- Top Floating Badge -->
            <div class="absolute top-6 inset-x-0 text-center px-4">
              <span class="inline-block px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.24em] bg-white/20 backdrop-blur-md text-white border border-white/30">
                {{ shortBadge }}
              </span>
            </div>
            <!-- Bottom Editorial Typography Overlay -->
            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 text-center text-white space-y-2">
              <div class="text-xs uppercase tracking-[0.22em] text-amber-100/90 kh-text">{{ eventTitle }}</div>
              <h1 class="text-4xl sm:text-5xl font-bold leading-tight drop-shadow-lg" :style="{ fontFamily: headingFontFamily }">
                {{ hostLine }}
              </h1>
              <div class="pt-2">
                <span class="inline-block px-4 py-1.5 rounded-full text-xs font-bold font-moulpali bg-white/20 backdrop-blur-md border border-white/35 text-white">
                  ភ្ញៀវកិត្តិយស៖ {{ guestDisplayName }}
                </span>
              </div>
            </div>
          </div>

          <!-- 3-Column Editorial Magazine Date Strip (No Boxed Calendar!) -->
          <div
            class="grid grid-cols-3 divide-x py-4 px-3 text-center border-b"
            :style="{ backgroundColor: config.colors.surface, borderColor: `${goldAccent}35` }"
          >
            <div class="px-2">
              <div class="text-[10px] uppercase tracking-widest opacity-65">Date</div>
              <div class="text-2xl font-serif font-extrabold" :style="{ color: config.colors.accent }">
                {{ calendarData?.highlightDay || '27' }}
              </div>
            </div>
            <div class="px-2">
              <div class="text-[10px] uppercase tracking-widest opacity-65">Month &amp; Year</div>
              <div class="text-xs sm:text-sm font-extrabold uppercase tracking-wider mt-1" :style="{ color: config.colors.primary }">
                {{ calendarData ? `${calendarData.monthLabel.slice(0, 3)} ${calendarData.year}` : 'DEC 2026' }}
              </div>
            </div>
            <div class="px-2">
              <div class="text-[10px] uppercase tracking-widest opacity-65">Venue</div>
              <div class="text-xs font-bold truncate mt-1 kh-text" :style="{ color: config.colors.accent }">{{ venueName }}</div>
            </div>
          </div>

          <!-- Editorial Intro Note & Parents -->
          <div class="px-6 py-6 text-center space-y-4" :style="{ backgroundColor: config.colors.surface }">
            <p class="text-sm leading-relaxed italic opacity-90 kh-text max-w-md mx-auto">
              &ldquo;{{ greetingText }}&rdquo;
            </p>
            <div
              v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
              class="grid grid-cols-2 gap-4 pt-3 border-t text-xs"
              :style="{ borderColor: `${goldAccent}30` }"
            >
              <div>
                <div class="font-bold font-moulpali text-[11px] mb-1" :style="{ color: config.colors.primary }">មាតាបិតាកូនកម្លោះ</div>
                <div v-if="weddingDetails.groomFather" class="font-semibold kh-text">{{ weddingDetails.groomFather }}</div>
                <div v-if="weddingDetails.groomMother" class="font-semibold kh-text">{{ weddingDetails.groomMother }}</div>
              </div>
              <div class="border-l pl-3" :style="{ borderColor: `${goldAccent}30` }">
                <div class="font-bold font-moulpali text-[11px] mb-1" :style="{ color: config.colors.primary }">មាតាបិតាកូនក្រមុំ</div>
                <div v-if="weddingDetails.brideFather" class="font-semibold kh-text">{{ weddingDetails.brideFather }}</div>
                <div v-if="weddingDetails.brideMother" class="font-semibold kh-text">{{ weddingDetails.brideMother }}</div>
              </div>
            </div>
          </div>
        </section>
      </template>

      <!-- ===============================================================
           LAYOUT B: SWISS / VOGUE MINIMALIST EDITORIAL (Zero Heavy Boxes!)
           Minimalist Celebration, Ivory Classic, Nordic Clean
           =============================================================== -->
      <template v-else-if="innerLayout === 'swiss-minimal'">
        <section class="space-y-6 pt-2">
          <!-- Hairline Editorial Masthead -->
          <div class="border-y py-5 text-center space-y-2" :style="{ borderColor: `${config.colors.accent}35` }">
            <div class="text-[10px] font-bold uppercase tracking-[0.32em] opacity-70" :style="{ color: config.colors.primary }">
              {{ config.coverBadgeText }}
            </div>
            <h1 class="text-4xl sm:text-5xl font-light tracking-[0.12em] uppercase" :style="{ fontFamily: headingFontFamily, color: config.colors.accent }">
              {{ hostLine }}
            </h1>
            <div class="text-xs tracking-[0.16em] uppercase opacity-70 kh-text">{{ eventTitle }}</div>
          </div>

          <!-- Full-Width Uncropped Editorial Photo -->
          <div v-if="effectiveHeroImage" class="w-full aspect-[16/11] overflow-hidden shadow-md">
            <img :src="effectiveHeroImage" :alt="hostLine" class="w-full h-full object-cover" />
          </div>

          <!-- Swiss 2-Column Split: Giant Date Number Left | Guest Greeting Right -->
          <div class="grid grid-cols-12 gap-4 items-center border-y py-5" :style="{ borderColor: `${config.colors.accent}25` }">
            <div class="col-span-4 text-center border-r pr-3" :style="{ borderColor: `${config.colors.accent}25` }">
              <div class="text-4xl sm:text-5xl font-serif font-light leading-none" :style="{ color: config.colors.accent }">
                {{ calendarData?.highlightDay || '27' }}
              </div>
              <div class="text-[10px] font-bold uppercase tracking-[0.2em] mt-1 opacity-75">
                {{ calendarData ? `${calendarData.monthLabel.slice(0, 3)} ${calendarData.year}` : 'DEC 2026' }}
              </div>
            </div>
            <div class="col-span-8 text-left space-y-1.5 pl-1">
              <div class="text-[10px] uppercase tracking-[0.18em] opacity-60">Cordially Inviting</div>
              <div class="text-sm sm:text-base font-bold font-moulpali" :style="{ color: config.colors.accent }">
                {{ guestDisplayName }}
              </div>
              <p class="text-xs leading-relaxed opacity-80 kh-text">{{ greetingText }}</p>
            </div>
          </div>

          <!-- Parents Hairline Row -->
          <div
            v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
            class="grid grid-cols-2 gap-4 text-center text-xs pb-4 border-b"
            :style="{ borderColor: `${config.colors.accent}20` }"
          >
            <div>
              <div class="text-[10px] font-moulpali uppercase tracking-wider opacity-70 mb-1">មាតាបិតាកូនកម្លោះ</div>
              <div v-if="weddingDetails.groomFather" class="font-semibold kh-text">{{ weddingDetails.groomFather }}</div>
              <div v-if="weddingDetails.groomMother" class="font-semibold kh-text">{{ weddingDetails.groomMother }}</div>
            </div>
            <div class="border-l pl-3" :style="{ borderColor: `${config.colors.accent}20` }">
              <div class="text-[10px] font-moulpali uppercase tracking-wider opacity-70 mb-1">មាតាបិតាកូនក្រមុំ</div>
              <div v-if="weddingDetails.brideFather" class="font-semibold kh-text">{{ weddingDetails.brideFather }}</div>
              <div v-if="weddingDetails.brideMother" class="font-semibold kh-text">{{ weddingDetails.brideMother }}</div>
            </div>
          </div>
        </section>
      </template>

      <!-- ===============================================================
           LAYOUT C: FLORAL CATHEDRAL ARCH (Romantic Garden / Rose / Sakura)
           =============================================================== -->
      <template v-else-if="innerLayout === 'floral-cathedral'">
        <section
          class="relative rounded-[36px] p-6 sm:p-8 text-center shadow-xl border-2 overflow-hidden"
          :style="{ backgroundColor: config.colors.surface, borderColor: `${config.colors.primary}45` }"
        >
          <!-- Botanical Leaf / Floral Corners -->
          <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="68" class="pointer-events-none absolute top-0 left-0 opacity-75" />
          <KhmerOrnament kind="leaf-corner" :color="config.colors.primary" :size="68" class="pointer-events-none absolute top-0 right-0 rotate-90 opacity-75" />

          <div class="relative z-10 space-y-4">
            <div class="text-[10px] font-bold uppercase tracking-[0.24em]" :style="{ color: config.colors.primary }">
              {{ config.coverBadgeText }}
            </div>

            <!-- Cathedral Arch Photo + Overlapping Circular Gold Monogram Crest -->
            <div v-if="effectiveHeroImage" class="relative mx-auto max-w-[235px] pb-5">
              <div
                class="w-full h-72 rounded-t-full rounded-b-2xl overflow-hidden border-[3px] p-1.5 shadow-xl bg-white"
                :style="{ borderColor: config.colors.primary }"
              >
                <img :src="effectiveHeroImage" :alt="hostLine" class="w-full h-full object-cover rounded-t-full rounded-b-xl" />
              </div>
              <div
                class="absolute left-1/2 -translate-x-1/2 bottom-0 w-12 h-12 rounded-full border-2 border-white shadow-lg flex items-center justify-center text-xs font-serif font-extrabold text-white"
                style="background: linear-gradient(135deg, #d4af37 0%, #9a6c0f 100%);"
              >
                {{ monogram }}
              </div>
            </div>

            <h1 class="text-4xl font-bold pt-1" :style="{ fontFamily: headingFontFamily, color: config.colors.accent }">
              {{ hostLine }}
            </h1>
            <p class="text-xs font-semibold opacity-75 kh-text">{{ eventTitle }}</p>

            <!-- Soft Ribbon Guest Tag -->
            <div
              class="inline-flex items-center gap-2 px-5 py-2 rounded-full border text-sm font-bold font-moulpali shadow-xs"
              :style="{ backgroundColor: `${config.colors.primary}14`, borderColor: `${config.colors.primary}45`, color: config.colors.accent }"
            >
              <span>&#10047;</span>
              <span>{{ guestDisplayName }}</span>
              <span>&#10047;</span>
            </div>

            <p class="text-xs sm:text-sm leading-relaxed opacity-85 kh-text max-w-sm mx-auto">{{ greetingText }}</p>

            <div
              v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
              class="grid grid-cols-2 gap-3 text-xs rounded-2xl p-3.5 border"
              :style="subBlockStyle"
            >
              <div>
                <div class="font-bold font-moulpali text-[11px]" :style="{ color: config.colors.primary }">មាតាបិតាកូនកម្លោះ</div>
                <div v-if="weddingDetails.groomFather" class="font-semibold kh-text">{{ weddingDetails.groomFather }}</div>
                <div v-if="weddingDetails.groomMother" class="font-semibold kh-text">{{ weddingDetails.groomMother }}</div>
              </div>
              <div class="border-l pl-2" :style="{ borderColor: `${config.colors.primary}30` }">
                <div class="font-bold font-moulpali text-[11px]" :style="{ color: config.colors.primary }">មាតាបិតាកូនក្រមុំ</div>
                <div v-if="weddingDetails.brideFather" class="font-semibold kh-text">{{ weddingDetails.brideFather }}</div>
                <div v-if="weddingDetails.brideMother" class="font-semibold kh-text">{{ weddingDetails.brideMother }}</div>
              </div>
            </div>
          </div>
        </section>
      </template>

      <!-- ===============================================================
           LAYOUT D & E: ROYAL PALACE KBACH SCROLL / MIDNIGHT VELVET GALA
           =============================================================== -->
      <template v-else>
        <section
          class="relative rounded-3xl p-6 sm:p-8 text-center shadow-xl overflow-hidden"
          :class="themeStyle === 'midnight-gala' ? 'p-[2px] neon-gold-ring' : 'border-2'"
          :style="themeStyle === 'midnight-gala' ? {} : innerCardStyle"
        >
          <div :class="themeStyle === 'midnight-gala' ? 'rounded-[22px] p-6 sm:p-8 bg-[#0b1120] text-amber-50' : 'relative'">
            <!-- Ornate Corner Crests for Royal Palace -->
            <template v-if="innerLayout === 'royal-palace'">
              <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="pointer-events-none absolute -top-2 -left-2 opacity-80" />
              <KhmerOrnament kind="kbach-corner" :color="goldAccent" :size="44" class="pointer-events-none absolute -top-2 -right-2 rotate-90 opacity-80" />
            </template>

            <KhmerOrnament kind="lotus" :color="goldAccent" :size="68" class="mx-auto mb-2" />
            <div class="text-xs font-bold tracking-[0.14em] uppercase mb-2 kh-text" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.primary }">
              {{ config.coverBadgeText }}
            </div>

            <h1
              class="text-3xl sm:text-4xl font-bold mb-1.5"
              :class="isDarkTheme ? 'gold-calligraphy' : ''"
              :style="{
                fontFamily: headingFontFamily,
                ...(isDarkTheme ? {} : { color: config.colors.accent })
              }"
            >
              {{ hostLine }}
            </h1>
            <p class="text-sm font-semibold opacity-85 kh-text mb-5">{{ eventTitle }}</p>

            <!-- Circular Royal Medallion Portrait -->
            <div
              v-if="effectiveHeroImage"
              class="mb-6 mx-auto w-52 h-52 sm:w-56 sm:h-56 rounded-full overflow-hidden border-[3px] p-1.5 shadow-2xl"
              :style="{ borderColor: goldAccent, background: 'rgba(212,175,55,0.12)' }"
            >
              <img :src="effectiveHeroImage" :alt="`${hostLine} portrait`" class="w-full h-full object-cover rounded-full" />
            </div>

            <!-- Parents Block (មាតាបិតាទាំងសងខាង) -->
            <div
              v-if="weddingDetails && (weddingDetails.groomFather || weddingDetails.groomMother || weddingDetails.brideFather || weddingDetails.brideMother)"
              class="grid grid-cols-2 gap-3 text-xs rounded-2xl p-4 mb-5 border text-center"
              :style="subBlockStyle"
            >
              <div class="space-y-1">
                <div class="font-bold font-moulpali text-[11px]" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.primary }">
                  មាតាបិតាកូនកម្លោះ
                </div>
                <div v-if="weddingDetails.groomFather" class="font-semibold kh-text">{{ weddingDetails.groomFather }}</div>
                <div v-if="weddingDetails.groomMother" class="font-semibold kh-text">{{ weddingDetails.groomMother }}</div>
              </div>
              <div class="space-y-1 border-l pl-2" :style="{ borderColor: `${goldAccent}35` }">
                <div class="font-bold font-moulpali text-[11px]" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.primary }">
                  មាតាបិតាកូនក្រមុំ
                </div>
                <div v-if="weddingDetails.brideFather" class="font-semibold kh-text">{{ weddingDetails.brideFather }}</div>
                <div v-if="weddingDetails.brideMother" class="font-semibold kh-text">{{ weddingDetails.brideMother }}</div>
              </div>
            </div>

            <div
              class="inline-block rounded-xl px-4 py-2 text-sm font-bold font-moulpali mb-4 border"
              :style="subBlockStyle"
            >
              ភ្ញៀវកិត្តិយស៖ {{ guestDisplayName }}
            </div>

            <p class="text-sm leading-relaxed opacity-90 kh-text">
              {{ greetingText }}
            </p>
          </div>
        </section>
      </template>

      <!-- Save The Date / Live Countdown (Adapted to Layout: Swiss Hairline vs Editorial Banner vs Wall Calendar) -->
      <section
        v-if="config.sections.countdown && innerLayout !== 'swiss-minimal'"
        class="inv-reveal rounded-3xl p-6 shadow-xl border text-center space-y-4"
        :style="innerCardStyle"
      >
        <div class="text-xs font-bold uppercase tracking-[0.2em]" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.primary }">
          SAVE THE DATE &bull; កាលបរិច្ឆេទ
        </div>
        <div v-if="weddingDetails?.ceremonyDateKh" class="text-sm font-bold font-moulpali" :style="{ color: isDarkTheme ? '#FEF3C7' : config.colors.accent }">
          {{ weddingDetails.ceremonyDateKh }}
        </div>
        <div class="text-xs font-semibold opacity-80">{{ formattedDate }}</div>

        <!-- Mini Monthly Wall Calendar Grid (shown on Floral Cathedral & Royal Palace, omitted on Editorial Cinema which has its 3-col strip) -->
        <div v-if="calendarData && innerLayout !== 'editorial-cinema'" class="max-w-[270px] mx-auto rounded-2xl p-3.5 border shadow-inner" :style="subBlockStyle">
          <div class="text-xs font-extrabold uppercase tracking-widest mb-2" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">
            {{ calendarData.monthLabel }} {{ calendarData.year }}
          </div>
          <div class="grid grid-cols-7 gap-1 text-[10px] font-bold opacity-65 mb-1">
            <span v-for="d in ['S','M','T','W','T','F','S']" :key="d">{{ d }}</span>
          </div>
          <div class="grid grid-cols-7 gap-1 text-[11px] font-semibold">
            <span v-for="blank in calendarData.startBlank" :key="'b' + blank" />
            <span
              v-for="day in calendarData.daysInMonth"
              :key="day"
              class="h-7 w-7 mx-auto rounded-full flex items-center justify-center transition"
              :class="day === calendarData.highlightDay ? 'font-extrabold shadow-md inv-date-glow text-white' : 'opacity-80'"
              :style="day === calendarData.highlightDay ? { backgroundColor: goldAccent } : {}"
            >
              {{ day }}
            </span>
          </div>
        </div>

        <ClientOnly>
          <div v-if="countdown.active" class="grid grid-cols-4 gap-2 max-w-xs mx-auto pt-1">
            <div class="rounded-xl py-2.5 px-1 border" :style="subBlockStyle">
              <div class="text-lg font-extrabold" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">{{ countdown.days }}</div>
              <div class="text-[10px] uppercase opacity-70 font-semibold">Days</div>
            </div>
            <div class="rounded-xl py-2.5 px-1 border" :style="subBlockStyle">
              <div class="text-lg font-extrabold" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">{{ countdown.hours }}</div>
              <div class="text-[10px] uppercase opacity-70 font-semibold">Hours</div>
            </div>
            <div class="rounded-xl py-2.5 px-1 border" :style="subBlockStyle">
              <div class="text-lg font-extrabold" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">{{ countdown.minutes }}</div>
              <div class="text-[10px] uppercase opacity-70 font-semibold">Min</div>
            </div>
            <div class="rounded-xl py-2.5 px-1 border" :style="subBlockStyle">
              <div class="text-lg font-extrabold" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">{{ countdown.seconds }}</div>
              <div class="text-[10px] uppercase opacity-70 font-semibold">Sec</div>
            </div>
          </div>
        </ClientOnly>
      </section>

      <!-- Schedule Timeline -->
      <section
        v-if="config.sections.schedule && schedule.length"
        class="inv-reveal rounded-3xl p-6 shadow-xl border"
        :style="innerCardStyle"
      >
        <h2 class="text-lg font-bold font-moulpali mb-4 text-center" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">
          កម្មវិធីសិរីមង្គល
        </h2>
        <div class="relative space-y-3 pl-3 border-l-2" :style="{ borderColor: `${goldAccent}55` }">
          <div
            v-for="(item, idx) in schedule"
            :key="idx"
            class="relative flex items-start gap-3 p-3 rounded-xl border"
            :style="subBlockStyle"
          >
            <span class="text-xs font-bold px-2.5 py-1 rounded-lg shrink-0" :style="primaryButtonStyle">
              {{ item.time }}
            </span>
            <span class="text-sm font-medium kh-text">{{ item.title }}</span>
          </div>
        </div>
      </section>

      <!-- Meet The Couple (កូនកម្លោះ & កូនក្រមុំ) + Our Love Story History Timeline (ប្រវត្តិស្នេហា) -->
      <CoupleStorySections
        mode="couple-and-story"
        :images="effectiveGalleryImages"
        :moments="weddingDetails?.photoMoments || []"
        :host-line="hostLine"
        :wedding-details="weddingDetails"
        :dark-mode="isDarkTheme"
        :accent-color="goldAccent"
        :secondary-color="config.colors.primary"
        :surface-bg="config.colors.surface"
      />

      <!-- Venue & Shimmering Google Maps Button -->
      <section
        v-if="config.sections.googleMap"
        class="inv-reveal rounded-3xl p-6 shadow-xl border text-center"
        :style="innerCardStyle"
      >
        <h2 class="text-lg font-bold font-moulpali mb-1" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">
          ទីតាំងកម្មវិធី
        </h2>
        <p class="font-bold text-sm mb-1 kh-text">{{ venueName }}</p>
        <p class="text-xs opacity-80 mb-4 kh-text">{{ venueAddress }}</p>
        <a
          v-if="mapUrl"
          :href="mapUrl"
          target="_blank"
          rel="noopener"
          class="inv-map-shimmer inline-flex items-center justify-center px-6 py-2.5 rounded-full text-sm font-bold shadow-lg"
          :style="primaryButtonStyle"
        >
          បើកផែនទី Google Maps &rarr;
        </a>
      </section>

      <!-- Photo Gallery (3D Orbiting Photo Ring OR Polaroid / Masonry Arch / Ornate Frame / Editorial Grid) -->
      <section
        v-if="effectiveGalleryImages.length && galleryStyle === 'orbit-3d'"
        class="inv-reveal"
      >
        <PhotoOrbit3D
          :images="effectiveGalleryImages"
          :moments="weddingDetails?.photoMoments || []"
          title="កម្រងរូបភាពអនុស្សាវរីយ៍ 3D"
          :accent-color="goldAccent"
          :compact="compact"
        />
      </section>

      <section
        v-else-if="effectiveGalleryImages.length && galleryStyle === 'polaroid-tape'"
        class="inv-reveal rounded-3xl p-5 shadow-xl border"
        :style="innerCardStyle"
      >
        <PolaroidScrapbookGallery
          :images="effectiveGalleryImages"
          :moments="weddingDetails?.photoMoments || []"
          title="កម្រងរូបភាពអនុស្សាវរីយ៍"
          :dark-mode="isDarkTheme"
        />
      </section>

      <section
        v-else-if="effectiveGalleryImages.length"
        class="inv-reveal rounded-3xl p-6 shadow-xl border"
        :style="innerCardStyle"
      >
        <h2 class="text-lg font-bold font-moulpali mb-5 text-center" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">
          កម្រងរូបភាពអនុស្សាវរីយ៍
        </h2>
        <div class="grid grid-cols-2 gap-4">
          <div
            v-for="(img, i) in effectiveGalleryImages"
            :key="i"
            :class="[
              galleryStyle === 'polaroid-tape'
                ? `polaroid-card ${i % 2 === 0 ? 'polaroid-tilt-left' : 'polaroid-tilt-right'}`
                : 'space-y-1.5'
            ]"
          >
            <img
              :src="img"
              :alt="weddingDetails?.photoMoments?.[i]?.title || `Moment ${i + 1}`"
              loading="lazy"
              class="w-full object-cover object-top"
              :class="[
                galleryStyle === 'polaroid-tape' ? 'h-36 rounded-sm' : '',
                galleryStyle === 'masonry-arch' ? 'h-44 rounded-t-full rounded-b-xl border-2' : '',
                galleryStyle === 'ornate-frame' ? 'h-40 rounded-xl border-2 p-0.5' : '',
                galleryStyle === 'editorial-grid' ? 'h-40 rounded-2xl border' : ''
              ]"
              :style="galleryStyle === 'polaroid-tape' ? {} : { borderColor: `${goldAccent}65` }"
            />
            <div
              v-if="weddingDetails?.photoMoments?.[i]?.title"
              class="text-center text-[11px] font-bold kh-text truncate pt-1"
              :class="galleryStyle === 'polaroid-tape' ? 'text-slate-800' : ''"
            >
              {{ weddingDetails.photoMoments[i].title }}
            </div>
          </div>
        </div>
      </section>

      <!-- Romantic Closing Portrait Banner -->
      <CoupleStorySections
        mode="closing-banner"
        :images="effectiveGalleryImages"
        :moments="weddingDetails?.photoMoments || []"
        :host-line="hostLine"
        :wedding-details="weddingDetails"
        :dark-mode="isDarkTheme"
        :accent-color="goldAccent"
      />

      <!-- Background Music Floating Toggle -->
      <div v-if="bgMusicUrl" class="fixed bottom-5 right-5 z-50">
        <button
          type="button"
          class="px-4 py-2.5 rounded-full shadow-xl text-xs font-bold flex items-center gap-2"
          :style="primaryButtonStyle"
          @click="toggleMusic"
        >
          <span>{{ musicPlaying ? '&#10074;&#10074; Pause' : '&#9835; Music' }}</span>
        </button>
      </div>

      <!-- KHQR Digital Gift (ចងដៃ) -->
      <section
        v-if="config.sections.khqrGift && (compact || khqrGift?.enabled)"
        class="inv-reveal rounded-3xl p-6 shadow-xl border text-center"
        :style="innerCardStyle"
      >
        <div class="text-[11px] font-bold uppercase tracking-widest mb-1" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.primary }">
          KHQR DIGITAL GIFT
        </div>
        <h2 class="text-lg font-bold font-moulpali mb-1" :style="{ color: isDarkTheme ? '#FEF3C7' : config.colors.accent }">
          ចងដៃឌីជីថល
        </h2>
        <p class="text-xs opacity-80 mb-4 kh-text">
          {{ khqrGift?.note || 'សម្រាប់ភ្ញៀវកិត្តិយសដែលមិនអាចអញ្ជើញចូលរួមផ្ទាល់ អាចផ្ញើពាក្យជូនពរ និងចងដៃតាមរយៈ KHQR។' }}
        </p>

        <div class="rounded-2xl p-4 inline-block border max-w-[240px] w-full" :style="subBlockStyle">
          <img
            v-if="khqrGift?.qrImageUrl"
            :src="khqrGift.qrImageUrl"
            alt="KHQR Code"
            class="w-40 h-40 object-contain mx-auto rounded-xl bg-white p-2 mb-2"
          />
          <div
            v-else
            class="w-36 h-36 mx-auto rounded-xl bg-white border border-dashed flex flex-col items-center justify-center text-xs font-bold mb-2 text-slate-800"
            :style="{ borderColor: goldAccent }"
          >
            <span>KHQR</span>
            <span class="text-[10px] opacity-70 mt-1">ABA / ACLEDA</span>
          </div>
          <div class="text-xs font-extrabold">{{ khqrGift?.bankName || 'ABA Bank (KHQR)' }}</div>
          <div class="text-xs font-semibold opacity-85">{{ khqrGift?.accountName || hostLine }}</div>
          <div v-if="khqrGift?.accountNumber" class="text-[11px] font-mono opacity-80 mt-0.5">
            {{ khqrGift.accountNumber }}
          </div>
        </div>
      </section>

      <!-- RSVP Slot -->
      <section
        v-if="config.sections.rsvp"
        class="inv-reveal inv-rsvp-breathe rounded-3xl p-6 shadow-xl border"
        :style="innerCardStyle"
      >
        <slot name="rsvp">
          <h2 class="text-lg font-bold font-moulpali mb-2 text-center" :style="{ color: isDarkTheme ? '#FDE68A' : config.colors.accent }">
            បញ្ជាក់ការចូលរួម &bull; RSVP
          </h2>
          <p class="text-xs opacity-80 text-center kh-text">ភ្ញៀវកិត្តិយសអាចបញ្ជាក់ការចូលរួម និងផ្ញើពាក្យជូនពរនៅទីនេះ។</p>
        </slot>
      </section>

      <!-- Replay Cover / Animation -->
      <div class="text-center pb-4">
        <button
          v-if="config.sections.envelopeIntro"
          type="button"
          class="text-xs font-semibold underline opacity-75 hover:opacity-100"
          @click="resetCover"
        >
          {{ effectiveCover === '3d-door' ? 'Replay 3D Door Animation' : effectiveCover === 'curtain-ribbon' ? 'Replay Curtain Opening' : effectiveCover === 'book-flip' ? 'Replay Book Flip' : effectiveCover === 'envelope-flap' ? 'Replay Envelope Opening' : 'Back to Cover' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TemplateUiConfig, EventScheduleItem, KhqrGiftInfo, WeddingDetails } from '~/types/invitation'

const props = withDefaults(defineProps<{
  config: TemplateUiConfig
  eventTitle?: string
  hostLine?: string
  weddingDetails?: WeddingDetails | null
  guestDisplayName?: string
  eventDate?: string
  venueName?: string
  venueAddress?: string
  mapUrl?: string
  greetingText?: string
  schedule?: EventScheduleItem[]
  khqrGift?: KhqrGiftInfo | null
  galleryImages?: string[]
  bgMusicUrl?: string
  compact?: boolean
}>(), {
  eventTitle: 'ពិធីមង្គលការ វ៉ាន់ពិច & ហត្ថា',
  hostLine: 'Vanpich & Hatha',
  weddingDetails: null,
  guestDisplayName: 'លោក សុខ ដារ៉ា',
  eventDate: '2026-12-27T17:00',
  venueName: 'Grand Ballroom, Koh Pich',
  venueAddress: 'Diamond Island, Phnom Penh',
  mapUrl: 'https://maps.google.com/?q=Koh+Pich+Phnom+Penh',
  greetingText: 'យើងខ្ញុំមានកិត្តិយសសូមគោរពអញ្ជើញ លោក លោកស្រី ចូលរួមជាភ្ញៀវកិត្តិយសក្នុងកម្មវិធីដ៏សប្បាយរីករាយនេះ។',
  schedule: () => [
    { time: '07:00 AM', title: 'ពិធីហែជំនូន • Groom Procession' },
    { time: '05:00 PM', title: 'ពិសាភោជនាហារ • Reception Dinner' }
  ],
  khqrGift: null,
  galleryImages: () => [],
  bgMusicUrl: '',
  compact: false
})

const themeStyle = computed(() => props.config.themeStyle || 'ivory')
const effectiveCover = computed(() => props.config.coverEffect || 'standard')
const galleryStyle = computed(() => props.config.galleryStyle || (isDarkTheme.value ? 'ornate-frame' : 'polaroid-tape'))

// 5 Genuinely Different Inner Page Layouts so templates don't look identical when opened!
const innerLayout = computed<'editorial-cinema' | 'swiss-minimal' | 'floral-cathedral' | 'royal-palace' | 'midnight-velvet'>(() => {
  const badge = (props.config.coverBadgeText || '').toLowerCase()
  const style = (props.config.style || '').toLowerCase()
  const ts = themeStyle.value.toLowerCase()
  const cov = effectiveCover.value.toLowerCase()

  if (ts === 'midnight-gala' || galleryStyle.value === 'orbit-3d') return 'midnight-velvet'
  if (isDarkTheme.value || props.config.ornamentStyle === 'khmer-gold' || ts === 'crimson' || ts === 'wine' || ts === 'royal-emerald') return 'royal-palace'
  if (badge.includes('minimal') || style === 'minimal' || ts === 'minimal-linen' || ts === 'nordic') return 'swiss-minimal'
  if (badge.includes('bohemian') || badge.includes('sunset') || badge.includes('coastal') || badge.includes('amalfi') || badge.includes('cinema') || ts === 'ocean-curtain' || cov === 'curtain-ribbon' || cov === 'book-flip') return 'editorial-cinema'
  return 'floral-cathedral'
})

// Detect dark background hex accurately so contrast is ALWAYS crisp
const isDarkTheme = computed(() => {
  if (['crimson', 'wine', 'royal-emerald', 'midnight-gala'].includes(themeStyle.value)) return true
  const hex = (props.config.colors.background || '').replace('#', '')
  if (hex.length !== 6) return false
  const r = parseInt(hex.slice(0, 2), 16)
  const g = parseInt(hex.slice(2, 4), 16)
  const b = parseInt(hex.slice(4, 6), 16)
  return (r * 299 + g * 587 + b * 114) / 1000 < 128
})

const goldAccent = computed(() => props.config.colors.primary || '#D4AF37')
const coverTextColor = computed(() => (isDarkTheme.value ? '#F8E7B9' : props.config.colors.text))

const headingFontFamily = computed(() => {
  const f = props.config.fonts.heading || 'Noto Serif Khmer'
  return `'${f}', 'Moulpali', 'Great Vibes', serif`
})

const rootStyle = computed(() => ({
  backgroundColor: props.config.colors.background,
  color: isDarkTheme.value ? '#FDF3D6' : props.config.colors.text,
  fontFamily: `'${props.config.fonts.body || 'Kantumruy Pro'}', 'Kantumruy Pro', 'Noto Sans Khmer', sans-serif`
}))

const coverCanvasStyle = computed(() => ({
  background: isDarkTheme.value
    ? `radial-gradient(circle at 50% 25%, ${props.config.colors.accent} 0%, ${props.config.colors.background} 75%)`
    : `linear-gradient(180deg, ${props.config.colors.surface} 0%, ${props.config.colors.background} 100%)`
}))

const innerCardStyle = computed(() => {
  if (isDarkTheme.value) {
    return {
      backgroundColor: 'rgba(15, 5, 8, 0.42)',
      borderColor: `${goldAccent.value}55`,
      color: '#FDF3D6',
      backdropFilter: 'blur(8px)'
    }
  }
  return {
    backgroundColor: `${props.config.colors.surface}F2`,
    borderColor: `${goldAccent.value}42`,
    color: props.config.colors.text
  }
})

const subBlockStyle = computed(() => {
  if (isDarkTheme.value) {
    return {
      backgroundColor: 'rgba(0, 0, 0, 0.28)',
      borderColor: `${goldAccent.value}38`,
      color: '#FEF3C7'
    }
  }
  return {
    backgroundColor: props.config.colors.background,
    borderColor: `${goldAccent.value}30`,
    color: props.config.colors.text
  }
})

const primaryButtonStyle = computed(() => ({
  backgroundColor: goldAccent.value,
  color: isDarkTheme.value ? '#1E1308' : '#FFFFFF'
}))

const shortBadge = computed(() => {
  const txt = props.config.coverBadgeText || ''
  return txt.split('•')[0]?.trim() || txt
})

function shortBtnLabel(txt?: string) {
  if (!txt) return ''
  return txt.split('•')[0]?.trim() || txt
}

const monogram = computed(() => {
  const parts = (props.hostLine || 'D & G').split('&').map(s => s.trim())
  const a = Array.from(parts[0] || 'D')[0] || 'D'
  const b = Array.from(parts[1] || 'G')[0] || 'G'
  return `${a.toUpperCase()} & ${b.toUpperCase()}`
})

// Deterministic falling particles (zero Math.random() for SSR hydration safety)
const particles = [
  { id: 1, left: '6%', size: '14px', duration: '11s', delay: '0s' },
  { id: 2, left: '18%', size: '12px', duration: '13s', delay: '2s' },
  { id: 3, left: '32%', size: '16px', duration: '10s', delay: '1s' },
  { id: 4, left: '49%', size: '11px', duration: '14s', delay: '3.2s' },
  { id: 5, left: '66%', size: '15px', duration: '12s', delay: '0.8s' },
  { id: 6, left: '80%', size: '13px', duration: '15s', delay: '2.5s' },
  { id: 7, left: '91%', size: '14px', duration: '11.5s', delay: '1.6s' }
]

const particleGlyph = computed(() => {
  const eff = props.config.particleEffect || (isDarkTheme.value ? 'gold-petals' : 'hearts')
  if (eff === 'none') return ''
  if (eff === 'hearts') return '♥'
  if (eff === 'sakura') return '✿'
  if (eff === 'sparkles') return '✦'
  return '❖'
})

const particleColor = computed(() => {
  const eff = props.config.particleEffect || (isDarkTheme.value ? 'gold-petals' : 'hearts')
  if (eff === 'sakura') return '#f472b6'
  if (eff === 'hearts') return isDarkTheme.value ? '#fbbf24' : '#e11d48'
  return goldAccent.value
})

const audioRef = ref<HTMLAudioElement | null>(null)
const musicPlaying = ref(false)
function toggleMusic() {
  if (!audioRef.value) return
  if (musicPlaying.value) {
    audioRef.value.pause()
    musicPlaying.value = false
  } else {
    void audioRef.value.play()
    musicPlaying.value = true
  }
}

const opened = ref(!props.config.sections.envelopeIntro)
const doorOpening = ref(false)
const showBurst = ref(false)

// Deterministic celebratory burst particles (zero Math.random() for SSR safety)
const burstParticles = computed(() => {
  const glyph = particleGlyph.value || '✦'
  const palette = [goldAccent.value, '#FDE68A', '#FFF7ED', particleColor.value]
  return [
    { id: 1, x: '-140px', y: '-120px', r: '160deg', size: '18px', color: palette[0], glyph },
    { id: 2, x: '130px', y: '-130px', r: '-140deg', size: '16px', color: palette[1], glyph: '✦' },
    { id: 3, x: '-170px', y: '20px', r: '210deg', size: '15px', color: palette[2], glyph: '❖' },
    { id: 4, x: '165px', y: '10px', r: '-200deg', size: '18px', color: palette[3], glyph },
    { id: 5, x: '-90px', y: '-170px', r: '110deg', size: '14px', color: palette[1], glyph: '✦' },
    { id: 6, x: '85px', y: '-165px', r: '-120deg', size: '16px', color: palette[0], glyph },
    { id: 7, x: '-125px', y: '125px', r: '250deg', size: '15px', color: palette[3], glyph: '❖' },
    { id: 8, x: '120px', y: '135px', r: '-240deg', size: '17px', color: palette[1], glyph },
    { id: 9, x: '-35px', y: '-190px', r: '190deg', size: '13px', color: palette[2], glyph: '✦' },
    { id: 10, x: '30px', y: '-185px', r: '-180deg', size: '15px', color: palette[0], glyph },
    { id: 11, x: '-195px', y: '-55px', r: '280deg', size: '14px', color: palette[1], glyph },
    { id: 12, x: '190px', y: '-60px', r: '-270deg', size: '15px', color: palette[3], glyph: '✦' }
  ]
})

const effectiveHeroImage = computed(() => {
  if (props.galleryImages && props.galleryImages.length) return props.galleryImages[0]
  return props.config.thumbnailUrl || '/templates/ba-vanpich-hatha/ba-01.webp'
})

const effectiveGalleryImages = computed(() => {
  if (props.galleryImages && props.galleryImages.length) return props.galleryImages
  const base = [
    props.config.thumbnailUrl || '/templates/ba-vanpich-hatha/ba-01.webp',
    '/templates/ba-vanpich-hatha/ba-02.webp',
    '/templates/ba-vanpich-hatha/ba-06.webp',
    '/templates/ba-vanpich-hatha/ba-08.webp',
    '/templates/ba-vanpich-hatha/ba-12.webp',
    '/templates/ba-vanpich-hatha/ba-18.webp',
    '/templates/ba-vanpich-hatha/ba-24.webp',
    '/templates/ba-vanpich-hatha/ba-30.webp'
  ]
  return Array.from(new Set(base.filter(Boolean))).slice(0, galleryStyle.value === 'orbit-3d' ? 8 : 6)
})

function triggerCoverOpen(delayMs = 1000) {
  if (doorOpening.value) return
  doorOpening.value = true
  showBurst.value = true
  // Auto-play background music inside user tap gesture (supported on mobile Safari & Chrome)
  if (props.bgMusicUrl && audioRef.value && !musicPlaying.value) {
    audioRef.value.play().then(() => {
      musicPlaying.value = true
    }).catch(() => {})
  }
  setTimeout(() => {
    opened.value = true
    nextTick(() => setupScrollReveal())
  }, delayMs)
  setTimeout(() => {
    showBurst.value = false
  }, 1350)
}

function resetCover() {
  doorOpening.value = false
  showBurst.value = false
  opened.value = false
}

watch(() => props.config.sections.envelopeIntro, (val) => {
  doorOpening.value = false
  opened.value = !val
  if (opened.value) nextTick(() => setupScrollReveal())
})

let revealObserver: IntersectionObserver | null = null
function setupScrollReveal() {
  if (!import.meta.client) return
  if (revealObserver) revealObserver.disconnect()
  const els = document.querySelectorAll('.inv-reveal')
  if (!els.length) return
  if (!('IntersectionObserver' in window)) {
    els.forEach(el => el.classList.add('is-visible'))
    return
  }
  revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible')
        revealObserver?.unobserve(entry.target)
      }
    })
  }, { threshold: 0.12 })
  els.forEach(el => revealObserver?.observe(el))
}

// Pure deterministic date formatting (SSR safe — zero hydration mismatch)
const MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']

const formattedDateShort = computed(() => {
  const raw = props.eventDate || ''
  const parts = raw.split('T')[0]?.split('-')
  if (!parts || parts.length !== 3) return raw
  const m = Number(parts[1]) - 1
  const d = Number(parts[2])
  if (m < 0 || m > 11 || Number.isNaN(d)) return raw
  return `${d} ${MONTHS[m]} ${parts[0]}`
})

const formattedDate = computed(() => {
  const raw = props.eventDate || ''
  const [dp, tp] = raw.split('T')
  const parts = dp?.split('-')
  if (!parts || parts.length !== 3) return raw
  const m = Number(parts[1]) - 1
  const d = Number(parts[2])
  if (m < 0 || m > 11 || Number.isNaN(d)) return raw
  return `${d} ${MONTHS[m]} ${parts[0]}${tp ? ` • ${tp.slice(0, 5)}` : ''}`
})

const calendarData = computed(() => {
  const parts = (props.eventDate || '').split('T')[0]?.split('-')
  if (!parts || parts.length !== 3) return null
  const year = Number(parts[0])
  const monthIdx = Number(parts[1]) - 1
  const day = Number(parts[2])
  if (Number.isNaN(year) || monthIdx < 0 || monthIdx > 11 || Number.isNaN(day)) return null
  const startBlank = new Date(Date.UTC(year, monthIdx, 1)).getUTCDay()
  const daysInMonth = new Date(Date.UTC(year, monthIdx + 1, 0)).getUTCDate()
  return {
    year,
    monthLabel: MONTHS[monthIdx],
    startBlank,
    daysInMonth,
    highlightDay: day
  }
})

const nowTs = ref(0)
let timer: ReturnType<typeof setInterval> | null = null
onMounted(() => {
  nowTs.value = Date.now()
  timer = setInterval(() => {
    nowTs.value = Date.now()
  }, 1000)
  if (opened.value) nextTick(() => setupScrollReveal())
})
onUnmounted(() => {
  if (timer) clearInterval(timer)
  if (revealObserver) revealObserver.disconnect()
})

const countdown = computed(() => {
  const target = new Date(props.eventDate).getTime()
  if (!nowTs.value || Number.isNaN(target) || target <= nowTs.value) {
    return { active: false, days: '00', hours: '00', minutes: '00', seconds: '00' }
  }
  const diff = Math.floor((target - nowTs.value) / 1000)
  return {
    active: true,
    days: String(Math.floor(diff / 86400)).padStart(2, '0'),
    hours: String(Math.floor((diff % 86400) / 3600)).padStart(2, '0'),
    minutes: String(Math.floor((diff % 3600) / 60)).padStart(2, '0'),
    seconds: String(diff % 60).padStart(2, '0')
  }
})
</script>

<style scoped>
.door-3d-stage {
  perspective: 1400px;
  transform-style: preserve-3d;
}

.door-panel {
  transition: transform 1.15s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.9s ease;
  backface-visibility: hidden;
  will-change: transform;
}

.door-panel-left {
  transform-origin: left center;
}

.door-panel-right {
  transform-origin: right center;
}

.door-open-left {
  transform: rotateY(-118deg);
}

.door-open-right {
  transform: rotateY(118deg);
}

.book-flip-stage {
  perspective: 1500px;
}

.book-cover-leaf {
  transform-origin: left center;
  transition: transform 1.05s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.8s ease;
  backface-visibility: hidden;
}

.book-cover-flipped {
  transform: rotateY(-135deg);
  opacity: 0.25;
}

.env-top-flap {
  transform-origin: top center;
  transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
  transform-style: preserve-3d;
}

.env-top-flap-open {
  transform: translateY(100%) rotateX(175deg);
}

.env-photo-letter {
  transition: transform 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.22s, opacity 0.35s ease 0.12s;
  will-change: transform, opacity;
}

.env-photo-letter-in {
  transform: translateY(20px) scale(0.92);
  opacity: 0;
}

.env-photo-letter-out {
  transform: translateY(-195px) scale(1.04);
  opacity: 1;
}
</style>
