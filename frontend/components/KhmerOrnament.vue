<template>
  <!-- Luxury Royal Wedding Crest (Intertwined Gold Rings, Diamond Crown & Khmer Filigree Wreath) -->
  <svg
    v-if="kind === 'lotus'"
    :width="size"
    :height="Math.round(size * 0.72)"
    viewBox="0 0 140 100"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <defs>
      <linearGradient :id="gradId" x1="15" y1="8" x2="125" y2="92" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#FFF7D6" />
        <stop offset="45%" :stop-color="color" />
        <stop offset="100%" stop-color="#9A6B16" />
      </linearGradient>
    </defs>

    <!-- Royal Top Diamond Star & Crown Arch -->
    <path d="M70 6L74.5 16L84 19.5L74.5 23L70 33L65.5 23L56 19.5L65.5 16L70 6Z" :fill="`url(#${gradId})`" />
    <path d="M44 26C52 18 60 15 70 15C80 15 88 18 96 26" :stroke="`url(#${gradId})`" stroke-width="1.4" stroke-linecap="round" stroke-opacity="0.85" />
    <circle cx="42" cy="27" r="2" :fill="`url(#${gradId})`" />
    <circle cx="98" cy="27" r="2" :fill="`url(#${gradId})`" />

    <!-- Intertwined Wedding Rings -->
    <circle cx="58" cy="54" r="19" :stroke="`url(#${gradId})`" stroke-width="3.2" />
    <circle cx="58" cy="54" r="15.5" :stroke="`url(#${gradId})`" stroke-width="0.9" stroke-opacity="0.55" />
    <circle cx="82" cy="54" r="19" :stroke="`url(#${gradId})`" stroke-width="3.2" />
    <circle cx="82" cy="54" r="15.5" :stroke="`url(#${gradId})`" stroke-width="0.9" stroke-opacity="0.55" />

    <!-- Petite Heart Highlight at Ring Intersection -->
    <path d="M70 59.5C70 59.5 64.5 55.8 64.5 52.3C64.5 50.4 66 49 67.8 49C68.9 49 69.6 49.6 70 50.4C70.4 49.6 71.1 49 72.2 49C74 49 75.5 50.4 75.5 52.3C75.5 55.8 70 59.5 70 59.5Z" :fill="`url(#${gradId})`" />

    <!-- Left Royal Botanical / Kbach Wreath Wing -->
    <path d="M36 74C22 66 15 50 20 34C22 27 26 23 30 20" :stroke="`url(#${gradId})`" stroke-width="1.6" stroke-linecap="round" />
    <path d="M21 56C13 53 10 46 13 40C19 43 22 49 21 56Z" :fill="`url(#${gradId})`" fill-opacity="0.85" />
    <path d="M26 67C18 67 13 62 15 56C22 57 26 61 26 67Z" :fill="`url(#${gradId})`" fill-opacity="0.72" />
    <path d="M22 42C16 37 16 30 21 26C25 31 26 37 22 42Z" :fill="`url(#${gradId})`" fill-opacity="0.8" />

    <!-- Right Royal Botanical / Kbach Wreath Wing -->
    <path d="M104 74C118 66 125 50 120 34C118 27 114 23 110 20" :stroke="`url(#${gradId})`" stroke-width="1.6" stroke-linecap="round" />
    <path d="M119 56C127 53 130 46 127 40C121 43 118 49 119 56Z" :fill="`url(#${gradId})`" fill-opacity="0.85" />
    <path d="M114 67C122 67 127 62 125 56C118 57 114 61 114 67Z" :fill="`url(#${gradId})`" fill-opacity="0.72" />
    <path d="M118 42C124 37 124 30 119 26C115 31 114 37 118 42Z" :fill="`url(#${gradId})`" fill-opacity="0.8" />

    <!-- Bottom Royal Flourish & Diamond -->
    <path d="M34 83C50 91 90 91 106 83" :stroke="`url(#${gradId})`" stroke-width="1.5" stroke-linecap="round" stroke-opacity="0.85" />
    <path d="M70 84L74 89L70 94L66 89L70 84Z" :fill="`url(#${gradId})`" />
    <circle cx="56" cy="89" r="1.7" :fill="`url(#${gradId})`" fill-opacity="0.8" />
    <circle cx="84" cy="89" r="1.7" :fill="`url(#${gradId})`" fill-opacity="0.8" />
  </svg>

  <!-- Khmer Kbach Corner Flourish -->
  <svg
    v-else-if="kind === 'kbach-corner'"
    :width="size"
    :height="size"
    viewBox="0 0 64 64"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <path d="M4 58V14C4 8.5 8.5 4 14 4H58" :stroke="color" stroke-width="2" stroke-linecap="round" />
    <path d="M10 48V18C10 13.6 13.6 10 18 10H48" :stroke="color" stroke-width="1" stroke-opacity="0.65" />
    <path d="M4 26C10 22 14 14 26 4" :stroke="color" stroke-width="1.5" stroke-opacity="0.85" />
    <circle cx="15" cy="15" r="2.5" :fill="color" />
    <path d="M20 4C18 10 10 18 4 20" :stroke="color" stroke-width="1.2" stroke-opacity="0.6" />
  </svg>

  <!-- Botanical Leaf Corner -->
  <svg
    v-else-if="kind === 'leaf-corner'"
    :width="size"
    :height="size"
    viewBox="0 0 72 72"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <path d="M6 62C12 34 32 14 62 6" :stroke="color" stroke-width="1.6" stroke-linecap="round" />
    <path d="M18 38C10 30 12 20 20 18C26 24 26 32 18 38Z" :fill="color" fill-opacity="0.55" />
    <path d="M32 24C26 14 30 6 38 6C42 14 38 22 32 24Z" :fill="color" fill-opacity="0.45" />
    <path d="M24 44C34 42 42 36 42 28C32 30 26 36 24 44Z" :fill="color" fill-opacity="0.4" />
    <path d="M42 18C50 18 58 14 60 8C52 8 44 12 42 18Z" :fill="color" fill-opacity="0.5" />
    <circle cx="12" cy="52" r="2.5" :fill="color" fill-opacity="0.7" />
  </svg>

  <!-- Royal Filigree Horizontal Divider -->
  <svg
    v-else
    :width="size"
    height="20"
    viewBox="0 0 180 20"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <path d="M4 10H72" :stroke="color" stroke-width="1.2" stroke-opacity="0.7" stroke-linecap="round" />
    <path d="M108 10H176" :stroke="color" stroke-width="1.2" stroke-opacity="0.7" stroke-linecap="round" />
    <path d="M90 3L96 10L90 17L84 10L90 3Z" :fill="color" />
    <circle cx="77" cy="10" r="2" :fill="color" fill-opacity="0.8" />
    <circle cx="103" cy="10" r="2" :fill="color" fill-opacity="0.8" />
  </svg>
</template>

<script setup lang="ts">
const props = withDefaults(defineProps<{
  kind?: 'lotus' | 'kbach-corner' | 'leaf-corner' | 'divider'
  color?: string
  size?: number
}>(), {
  kind: 'lotus',
  color: '#D4AF37',
  size: 72
})

const gradId = computed(() => `wedding-crest-${(props.color || 'gold').replace(/[^a-zA-Z0-9]/g, '')}`)
</script>
