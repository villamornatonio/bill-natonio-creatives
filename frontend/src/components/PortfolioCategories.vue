<template>
  <section class="section" id="portfolio">
    <div class="section-head">
      <div>
        <h2>{{ content.heading || 'Explore my work' }}</h2>
        <div class="mark"></div>
      </div>
      <p>{{ content.view_all_text || 'View all portfolio →' }}</p>
    </div>
    <div class="categories">
      <button
        v-for="(category, index) in categories"
        :key="`${category.name}-${index}`"
        type="button"
        class="cat"
        :aria-label="`Open ${category.name} gallery`"
        @click="openGallery(category)"
      >
        <img :src="category.image" :alt="category.name" />
        <span>
          {{ category.name }}
          <small>View gallery ↗</small>
        </span>
      </button>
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
  loading: Boolean,
})

const content = computed(() => getHomepageSection(props.homepage, 'portfolio_categories'))
const categories = computed(() => {
  const galleries = props.homepage?.portfolio_galleries

  if (galleries?.length) {
    return galleries.map((gallery) => ({
      name: gallery.name,
      slug: gallery.slug,
      image: gallery.cover_image || gallery.images[0]?.image,
      gallery: gallery.images,
    }))
  }

  return []
})

const openGallery = (category) => {
  window.dispatchEvent(new CustomEvent('open-gallery', {
    detail: {
      title: category.name,
      images: category.gallery || [{ image: category.image, alt: category.name }],
    },
  }))
}
</script>
