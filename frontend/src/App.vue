<template>
  <div class="wrap">
    <!-- Navigation -->
    <Navigation :homepage="homepage" :loading="loading" />

    <ContentPage v-if="standalonePage" :page="standalonePage" />
    <template v-else>
      <!-- Hero Section -->
      <Hero
        v-if="hasHomepageSection(homepage, 'hero')"
        :homepage="homepage"
        :loading="loading"
      />

      <!-- Portfolio Categories -->
      <PortfolioCategories
        v-if="hasHomepageSection(homepage, 'portfolio_categories')"
        :homepage="homepage"
        :loading="loading"
      />

      <!-- About Section -->
      <About
        v-if="hasHomepageSection(homepage, 'about')"
        :homepage="homepage"
        :loading="loading"
      />

      <Pricing
        v-if="hasHomepageSection(homepage, 'pricing')"
        :homepage="homepage"
      />

      <!-- Latest Stories -->
      <LatestStories
        v-if="hasHomepageSection(homepage, 'latest_stories')"
        :homepage="homepage"
        :loading="loading"
      />

      <!-- Instagram Gallery -->
      <InstagramGallery
        v-if="hasHomepageSection(homepage, 'instagram_gallery')"
        :homepage="homepage"
        :loading="loading"
      />

      <!-- Contact call-to-action -->
      <Newsletter
        v-if="hasHomepageSection(homepage, 'newsletter')"
        :homepage="homepage"
        :loading="loading"
      />

      <ContactForm />
    </template>

    <!-- Footer -->
    <Footer
      v-if="hasHomepageSection(homepage, 'footer')"
      :homepage="homepage"
      :loading="loading"
    />

    <!-- Image Modal -->
    <ImageModal />
    <CookieConsent />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { errorPageForPath, pageForPath, validSitePaths } from './sitePages'
import { hasHomepageSection } from './composables/useHomepageSection'
import Navigation from './components/Navigation.vue'
import Hero from './components/Hero.vue'
import PortfolioCategories from './components/PortfolioCategories.vue'
import About from './components/About.vue'
import LatestStories from './components/LatestStories.vue'
import InstagramGallery from './components/InstagramGallery.vue'
import Newsletter from './components/Newsletter.vue'
import ContactForm from './components/ContactForm.vue'
import Footer from './components/Footer.vue'
import ImageModal from './components/ImageModal.vue'
import ContentPage from './components/ContentPage.vue'
import CookieConsent from './components/CookieConsent.vue'
import Pricing from './components/Pricing.vue'

const homepage = ref(null)
const loading = ref(true)
const contentPage = pageForPath(window.location.pathname)
const isKnownPath = validSitePaths.includes(window.location.pathname.replace(/\/+$/, '') || '/')
const systemErrorPage = errorPageForPath(window.location.pathname)
const isHomePath = (window.location.pathname.replace(/\/+$/, '') || '/') === '/'
const standalonePage = isHomePath ? null : (contentPage || systemErrorPage || {
  title: 'Page not found',
  description: 'The page you requested could not be found.',
  eyebrow: '404',
  sections: [{
    title: 'Return to the homepage',
    body: 'Use the main navigation or the contact link below to continue browsing Bill Natonio Creatives.',
  }],
  action: { href: '/', label: 'Back to homepage →' },
})

const setMeta = (selector, value, attribute = 'content') => {
  document.querySelector(selector)?.setAttribute(attribute, value)
}

const setStructuredData = (page) => {
  document.querySelector('script[data-page-structured-data]')?.remove()

  if (window.location.pathname !== '/faq') {
    return
  }

  const script = document.createElement('script')
  script.type = 'application/ld+json'
  script.dataset.pageStructuredData = 'true'
  script.textContent = JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: page.sections.map((section) => ({
      '@type': 'Question',
      name: section.title,
      acceptedAnswer: {
        '@type': 'Answer',
        text: section.body,
      },
    })),
  })
  document.head.appendChild(script)
}

const updatePageMetadata = (
  websiteName = 'Bill Natonio Creatives',
  tagline = 'Photography and Visual Storytelling',
  description = 'Photography and visual storytelling by Bill Natonio Creatives.',
) => {
  document.title = standalonePage
    ? `${standalonePage.title} — ${websiteName}`
    : `${websiteName} — ${tagline}`

  const siteUrl = (import.meta.env.VITE_SITE_URL || window.location.origin).replace(/\/$/, '')
  const pageDescription = standalonePage?.description || description
  const canonicalUrl = `${siteUrl}${window.location.pathname}`

  setMeta('meta[name="description"]', pageDescription)
  setMeta('meta[property="og:title"]', document.title)
  setMeta('meta[property="og:description"]', pageDescription)
  setMeta('meta[property="og:url"]', canonicalUrl)
  setMeta('meta[name="twitter:title"]', document.title)
  setMeta('meta[name="twitter:description"]', pageDescription)
  setMeta('link[rel="canonical"]', canonicalUrl, 'href')
  setMeta('meta[name="robots"]', isKnownPath ? 'index, follow, max-image-preview:large' : 'noindex, follow')

  if (contentPage) {
    setStructuredData(contentPage)
  }
}

onMounted(async () => {
  updatePageMetadata()

  try {
    const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000'
    const response = await fetch(`${apiUrl}/api/v1/homepage`)
    
    if (!response.ok) {
      throw new Error(`API error: ${response.status}`)
    }
    
    homepage.value = await response.json()

    const websiteName = homepage.value?.settings?.website_name || 'Bill Natonio Creatives'
    const tagline = homepage.value?.settings?.website_tagline || 'Photography and Visual Storytelling'
    const description = homepage.value?.settings?.website_description

    updatePageMetadata(websiteName, tagline, description)
  } catch (err) {
    console.error('Failed to load homepage:', err)
  } finally {
    loading.value = false

  }
})
</script>

<style>
html {
  scroll-behavior: smooth;
}

::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
}

::-webkit-scrollbar-thumb {
  background: #d9b52e;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #c9a01e;
}
</style>
