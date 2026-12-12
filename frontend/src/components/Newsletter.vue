<template>
  <section class="newsletter">
    <div class="news-title">
      <div class="mail-icon">✉</div>
      <div>
        <strong>{{ content.heading || 'Stay inspired' }}</strong>
        <p>{{ content.description || 'Occasional stories, recent work and photography updates.' }}</p>
      </div>
    </div>
    <a class="subscribe subscribe-cta" href="/#contact">Start a conversation →</a>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { getHomepageSection } from '../composables/useHomepageSection'

const props = defineProps({
  homepage: {
    type: Object,
    default: null,
  },
  loading: Boolean,
})

const content = computed(() => getHomepageSection(props.homepage, 'newsletter'))
</script>
