<template>
  <section class="about" id="about">
    <div class="collage">
      <div class="one">
        <img :src="images[0]" alt="Portrait of a person" @click="openImage" />
      </div>
      <div class="two">
        <img :src="images[1]" alt="Wedding moment" @click="openImage" />
      </div>
      <div class="three">
        <img :src="images[2]" alt="Couple together" @click="openImage" />
      </div>
    </div>
    <div class="about-copy">
      <div class="eyebrow">{{ about.eyebrow || 'A little about me' }}</div>
      <h2>{{ about.heading || "Hi, I'm Bill." }}</h2>
      <div class="mark"></div>
      <p>{{ about.introduction || 'Photography has given me a way to slow down and notice the moments that matter.' }}</p>
      <div class="stats">
        <div v-for="(stat, index) in statistics" :key="`${stat.label}-${index}`" class="stat">
          <strong>{{ stat.label }}</strong>
          <span>{{ stat.value }}</span>
        </div>
      </div>
      <a class="btn outline" :href="about.button_url || '#contact'">{{ about.button_text || 'More about me' }}</a>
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

const about = computed(() => getHomepageSection(props.homepage, 'about'))
const images = computed(() => [
  about.value.main_portrait || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900',
  ...(about.value.collage_images?.length
    ? about.value.collage_images.map((image) => typeof image === 'string' ? image : image.url)
    : [
        'https://images.unsplash.com/photo-1519741497674-611481863552?w=700',
        'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=700',
      ]),
])
const statistics = computed(() => about.value.statistics?.length
  ? about.value.statistics
  : [
      { label: 'People', value: 'First approach' },
      { label: 'Real', value: 'Moments captured' },
      { label: 'Always', value: 'Made with care' },
    ])

const openImage = (event) => {
  const img = event.currentTarget
  const modal = document.getElementById('modal')
  if (modal) {
    modal.querySelector('img').src = img.src
    modal.querySelector('img').alt = img.alt
    modal.classList.add('show')
  }
}
</script>
