<template>
  <div class="inline-flex items-center gap-2.5 select-none shrink-0 whitespace-nowrap">
    <!-- Royal Velvet & Gold Crest Icon -->
    <img
      src="/brand/dg-theabka-mark.svg"
      alt="DG.Theabka Logo"
      class="shrink-0 object-contain drop-shadow-sm"
      :class="size === 'lg' ? 'w-12 h-12' : size === 'sm' ? 'w-8 h-8' : 'w-10 h-10'"
    />

    <!-- Wordmark & Khmer Sub-Brand -->
    <div v-if="variant === 'full'" class="leading-tight whitespace-nowrap">
      <div
        class="font-serif font-extrabold tracking-tight"
        :class="size === 'lg' ? 'text-2xl' : size === 'sm' ? 'text-base' : 'text-lg'"
      >
        <span class="dg-brand-gold">DG</span><span class="text-[#20998b]">.</span><span class="dg-brand-gold">Theabka</span>
      </div>
      <div
        class="font-bold tracking-[0.1em] uppercase kh-text"
        :class="[
          size === 'lg' ? 'text-[11px]' : 'text-[9px]',
          dark ? 'text-amber-200/80' : 'text-[#20998b]'
        ]"
      >
        ធៀបការឌីជីថល <span class="hidden xl:inline">&bull; DIGITAL INVITATION</span>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
withDefaults(defineProps<{
  variant?: 'full' | 'mark'
  size?: 'sm' | 'md' | 'lg'
  dark?: boolean
}>(), {
  variant: 'full',
  size: 'md',
  dark: false
})
</script>

<style scoped>
.dg-brand-gold {
  background: linear-gradient(135deg, #9a6c0f 0%, #c99726 50%, #8a5d0c 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
</style>
