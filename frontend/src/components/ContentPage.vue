<template>
  <main class="content-page">
    <div class="content-page-heading">
      <p class="eyebrow">{{ page.eyebrow }}</p>
      <h1>{{ page.title }}</h1>
      <p>{{ page.description }}</p>
    </div>

    <div class="content-page-sections">
      <section v-for="section in page.sections" :key="section.title">
        <h2>{{ section.title }}</h2>
        <p>{{ section.body }}</p>
      </section>
    </div>

    <a
      class="btn primary content-page-cta"
      :href="page.action?.href || '/#contact'"
    >{{ page.action?.label || 'Get in touch →' }}</a>
  </main>
</template>

<script setup>
defineProps({
  page: {
    type: Object,
    required: true,
  },
})
</script>
