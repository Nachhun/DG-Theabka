<template>
  <!-- Sacred Golden Khmer Lotus Crest -->
  <svg
    v-if="kind === 'lotus'"
    :width="size"
    :height="Math.round(size * 0.62)"
    viewBox="0 0 120 74"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
  >
    <path d="M60 6C53 20 49 34 60 54C71 34 67 20 60 6Z" :fill="color" fill-opacity="0.95" />
    <path d="M60 54C46 48 36 33 40 16C48 22 55 34 60 54Z" :fill="color" fill-opacity="0.82" />
    <path d="M60 54C74 48 84 33 80 16C72 22 65 34 60 54Z" :fill="color" fill-opacity="0.82" />
    <path d="M60 55C40 53 23 42 18 28C30 30 46 39 60 55Z" :fill="color" fill-opacity="0.65" />
    <path d="M60 55C80 53 97 42 102 28C90 30 74 39 60 55Z" :fill="color" fill-opacity="0.65" />
    <path d="M22 60C40 65 80 65 98 60" :stroke="color" stroke-width="1.8" stroke-linecap="round" />
    <circle cx="60" cy="66" r="2.6" :fill="color" />
    <path d="M40 66H52M68 66H80" :stroke="color" stroke-width="1.3" stroke-linecap="round" stroke-opacity="0.7" />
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
withDefaults(defineProps<{
  kind?: 'lotus' | 'kbach-corner' | 'leaf-corner' | 'divider'
  color?: string
  size?: number
}>(), {
  kind: 'lotus',
  color: '#D4AF37',
  size: 72
})
</script>
