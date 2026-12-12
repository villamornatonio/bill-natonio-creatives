<template>
  <div
    id="modal"
    class="modal"
    :class="{ 'gallery-modal-open': galleryActive, show: galleryActive }"
    role="dialog"
    aria-modal="true"
    :aria-label="galleryActive ? `${galleryTitle} gallery` : 'Expanded photograph'"
  >
    <button class="close" aria-label="Close gallery" @click="closeModal">×</button>

    <template v-if="galleryActive">
      <button
        v-if="galleryImages.length > 1"
        class="gallery-nav gallery-nav-prev"
        aria-label="Previous image"
        @click.stop="previousImage"
      >←</button>

      <figure class="gallery-modal-figure">
        <img
          class="modal-main-image"
          :src="currentImage.image"
          :alt="currentImage.alt || galleryTitle"
        />
        <figcaption>
          <strong>{{ galleryTitle }}</strong>
          <span>{{ currentImage.caption || `${currentIndex + 1} of ${galleryImages.length}` }}</span>
        </figcaption>
      </figure>

      <button
        v-if="galleryImages.length > 1"
        class="gallery-nav gallery-nav-next"
        aria-label="Next image"
        @click.stop="nextImage"
      >→</button>

      <div v-if="galleryImages.length > 1" class="gallery-thumbnails">
        <button
          v-for="(image, index) in galleryImages"
          :key="image.id || `${image.image}-${index}`"
          :class="{ active: index === currentIndex }"
          :aria-label="`Show image ${index + 1}`"
          @click="currentIndex = index"
        >
          <img :src="image.image" :alt="image.alt || ''" />
        </button>
      </div>
    </template>

    <img v-else class="modal-main-image" alt="Expanded photograph" />
  </div>
</template>

<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'

const galleryActive = ref(false)
const galleryTitle = ref('')
const galleryImages = ref([])
const currentIndex = ref(0)
const currentImage = computed(() => galleryImages.value[currentIndex.value] || {})

const closeModal = () => {
  const modal = document.getElementById('modal')
  modal?.classList.remove('show')
  galleryActive.value = false
  galleryImages.value = []
  currentIndex.value = 0
}

const nextImage = () => {
  currentIndex.value = (currentIndex.value + 1) % galleryImages.value.length
}

const previousImage = () => {
  currentIndex.value = (currentIndex.value - 1 + galleryImages.value.length) % galleryImages.value.length
}

const openGallery = (event) => {
  const images = event.detail?.images || []
  if (! images.length) return

  galleryTitle.value = event.detail?.title || 'Portfolio'
  galleryImages.value = images
  currentIndex.value = 0
  galleryActive.value = true
  document.getElementById('modal')?.classList.add('show')
}

const handleKeydown = (event) => {
  if (event.key === 'Escape') closeModal()
  if (!galleryActive.value) return
  if (event.key === 'ArrowRight') nextImage()
  if (event.key === 'ArrowLeft') previousImage()
}

const handleClickOutside = (event) => {
  if (event.target?.id === 'modal' || event.target?.classList.contains('close')) {
    closeModal()
  }
}

onMounted(() => {
  window.addEventListener('open-gallery', openGallery)
  document.addEventListener('keydown', handleKeydown)
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  window.removeEventListener('open-gallery', openGallery)
  document.removeEventListener('keydown', handleKeydown)
  document.removeEventListener('click', handleClickOutside)
})
</script>
