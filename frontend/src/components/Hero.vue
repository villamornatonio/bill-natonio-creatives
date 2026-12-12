<template>
  <section class="hero">
    <img v-if="heroImage" :src="heroImage" :alt="heroAlt" />
    <div class="hero-copy">
      <div class="eyebrow">{{ heroEyebrow }}</div>
      <h1>{{ heroHeading }}</h1>
      <p>{{ heroDescription }}</p>
      <div class="actions">
        <a class="btn primary" :href="heroButtonUrl">{{ heroButtonText }} →</a>
        <a
          v-if="hasHomepageSection(homepage, 'latest_stories')"
          class="btn"
          :href="secondaryButtonUrl"
        >{{ secondaryButtonText }}</a>
      </div>
    </div>
    <div class="hero-meta">{{ heroMeta }}</div>
    <img
      class="signature"
      src="/images/bill-natonio-signature.png"
      alt="Bill Natonio signature"
    />
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { getHomepageSection, hasHomepageSection } from '../composables/useHomepageSection'

const props = defineProps({
  homepage: {
    type: Object,
    default: null,
  },
  loading: Boolean,
})

const hero = computed(() => getHomepageSection(props.homepage, 'hero'))
const heroImage = computed(() => hero.value.background_image || 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=2000')
const heroAlt = computed(() => hero.value.image_alt || 'Hero background image')
const heroEyebrow = computed(() => hero.value.location_text || 'Auckland · New Zealand · Available to travel')
const heroHeading = computed(() => hero.value.heading || 'Capturing\nreal moments.')
const heroDescription = computed(() => hero.value.description || "I'm Bill, a photographer and storyteller. I capture honest moments, genuine connections and the beauty in everything around us.")
const heroButtonText = computed(() => hero.value.primary_button_text || 'View portfolio')
const heroButtonUrl = computed(() => hero.value.primary_button_url || '#portfolio')
const secondaryButtonText = computed(() => hero.value.secondary_button_text || 'Read stories')
const secondaryButtonUrl = computed(() => hero.value.secondary_button_url || '#stories')
const heroMeta = computed(() => hero.value.meta || 'Weddings · Portraits · Events · Family · Couples')
</script>
