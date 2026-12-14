<template>
  <header class="nav">
    <a class="brand-logo brand-logo-header" href="/" aria-label="Bill Natonio Creatives home">
      <img src="/images/bill-natonio-creatives-logo-black.png" alt="Bill Natonio Creatives" />
    </a>

    <nav class="links" :style="{ display: mobileMenuOpen ? 'flex' : '', position: mobileMenuOpen ? 'absolute' : '', top: mobileMenuOpen ? '78px' : '', left: mobileMenuOpen ? '0' : '', right: mobileMenuOpen ? '0' : '', padding: mobileMenuOpen ? '20px' : '', background: mobileMenuOpen ? 'white' : '', flexDirection: mobileMenuOpen ? 'column' : '', boxShadow: mobileMenuOpen ? '0 8px 15px #0001' : '' }">
      <a href="/">Home</a>
      <a v-if="hasHomepageSection(homepage, 'portfolio_categories')" href="/#portfolio">Portfolio</a>
      <a v-if="hasHomepageSection(homepage, 'latest_stories')" href="/#stories">Blog</a>
      <a v-if="hasHomepageSection(homepage, 'about')" href="/#about">About</a>
      <a v-if="hasHomepageSection(homepage, 'pricing')" href="/#pricing">Pricing</a>
      <a href="/services">Services</a>
      <a href="/#contact">Contact</a>
    </nav>

    <button
      class="hamb"
      :aria-expanded="mobileMenuOpen"
      @click="mobileMenuOpen = !mobileMenuOpen"
      aria-label="Toggle navigation menu"
    >{{ mobileMenuOpen ? '×' : '☰' }}</button>
  </header>
</template>

<script setup>
import { computed, ref } from 'vue'
import { hasHomepageSection } from '../composables/useHomepageSection'

const props = defineProps({
  homepage: {
    type: Object,
    default: null,
  },
  loading: Boolean,
})

const mobileMenuOpen = ref(false)
const homepage = computed(() => props.homepage)

</script>
