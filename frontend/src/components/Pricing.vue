<template>
  <section class="section pricing-section" id="pricing">
    <div class="pricing-intro">
      <div>
        <p class="eyebrow">Packages & investment</p>
        <h2>{{ content.heading || 'Photography packages' }}</h2>
        <div class="mark"></div>
      </div>
      <p class="pricing-kicker">Thoughtfully created for your story</p>
    </div>

    <p v-if="content.description" class="pricing-description">{{ content.description }}</p>

    <div class="pricing-grid">
      <article
        v-for="(pricingPackage, index) in packages"
        :key="pricingPackage.id"
        class="pricing-card"
        :class="{ 'pricing-card-featured': pricingPackage.is_featured }"
      >
        <span v-if="pricingPackage.is_featured" class="pricing-featured-label">Most popular</span>
        <span class="pricing-card-number">0{{ index + 1 }}</span>
        <h3>{{ pricingPackage.name }}</h3>
        <strong class="pricing-price">{{ pricingPackage.price_label }}</strong>
        <p>{{ pricingPackage.description }}</p>
        <ul>
          <li v-for="feature in pricingPackage.features || []" :key="feature">
            <span aria-hidden="true">—</span>{{ feature }}
          </li>
        </ul>
        <a class="btn outline" href="/#contact">Enquire now</a>
      </article>
    </div>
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
})

const content = computed(() => getHomepageSection(props.homepage, 'pricing'))
const packages = computed(() => props.homepage?.pricing_packages || [])
</script>
