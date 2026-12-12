<template>
  <section class="section" id="stories">
    <div class="section-head">
      <div>
        <h2>{{ content.heading || 'Latest stories' }}</h2>
        <div class="mark"></div>
      </div>
      <p>{{ content.view_all_text || 'View all posts →' }}</p>
    </div>
    <div class="stories">
      <article
        v-for="(story, index) in stories"
        :key="`${story.title}-${index}`"
        class="story"
        @click="openImage($event)"
      >
        <div class="pic">
          <img :src="story.image" :alt="story.title" />
        </div>
        <div class="body">
          <span class="tag">{{ story.category }}</span>
          <h3>{{ story.title }}</h3>
          <p>{{ story.description }}</p>
        </div>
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
  loading: Boolean,
})

const content = computed(() => getHomepageSection(props.homepage, 'latest_stories'))
const stories = computed(() => {
  const defaultStories = [
    {
      id: 1,
      category: 'Weddings',
      title: 'The moments between the moments',
      description: 'Stories, details and memories worth keeping.',
      image: 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900',
    },
    {
      id: 2,
      category: 'Behind the lens',
      title: 'What I bring to a wedding day',
      description: 'A look at my photography approach.',
      image: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=700',
    },
    {
      id: 3,
      category: 'Couples',
      title: 'Making space for natural connection',
      description: 'Simple guidance, genuine moments.',
      image: 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=700',
    },
    {
      id: 4,
      category: 'Family',
      title: 'Photographs that feel like home',
      description: 'Keeping the everyday memories close.',
      image: 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=700',
    },
  ]

  return content.value.stories?.length
    ? content.value.stories
    : defaultStories
})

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
