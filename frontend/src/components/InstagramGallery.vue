<template>
  <section class="insta">
    <div class="insta-intro">
      ◎
      <strong>{{ content.heading || 'Follow my journey' }}</strong>
      @{{ instagramHandle }}
    </div>
    <div
      v-for="photo in photos"
      :key="photo.id"
      class="pic"
      @click="openImage($event)"
    >
      <img :src="photo.image" :alt="photo.alt" />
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

const content = computed(() => getHomepageSection(props.homepage, 'instagram_gallery'))
const photos = computed(() => {
  const defaultPhotos = [
    {
      id: 1,
      image: 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=400',
      alt: 'Landscape',
    },
    {
      id: 2,
      image: 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400',
      alt: 'Wedding',
    },
    {
      id: 3,
      image: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400',
      alt: 'Portrait',
    },
    {
      id: 4,
      image: 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=400',
      alt: 'Couple',
    },
    {
      id: 5,
      image: 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=400',
      alt: 'Family',
    },
  ]

  const configuredImages = content.value.images

  return configuredImages?.length
    ? configuredImages.map((image, index) => ({
        id: index,
        image: typeof image === 'string' ? image : image.url,
        alt: `Bill Natonio Creatives gallery image ${index + 1}`,
      }))
    : defaultPhotos
})

const instagramHandle = computed(() =>
  props.homepage?.settings?.instagram_handle || 'billnatoniocreatives'
)

const openImage = (event) => {
  const img = event.currentTarget.querySelector('img')
  const modal = document.getElementById('modal')
  if (modal) {
    modal.querySelector('img').src = img.src
    modal.querySelector('img').alt = img.alt
    modal.classList.add('show')
  }
}
</script>
