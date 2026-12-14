<template>
  <footer>
    <div class="footer">
      <div>
        <a class="brand-logo brand-logo-footer" href="/" aria-label="Bill Natonio Creatives home">
          <img src="/images/bill-natonio-creatives-logo-white.png" alt="Bill Natonio Creatives" />
        </a>
        <p>{{ footerDescription }}</p>
      </div>
      <div>
        <h4>Pages</h4>
        <a href="/">Home</a>
        <a v-if="hasHomepageSection(homepage, 'portfolio_categories')" href="/#portfolio">Portfolio</a>
        <a v-if="hasHomepageSection(homepage, 'about')" href="/#about">About</a>
        <a v-if="hasHomepageSection(homepage, 'pricing')" href="/#pricing">Pricing</a>
        <a v-if="hasHomepageSection(homepage, 'latest_stories')" href="/#stories">Blog</a>
        <a href="/#contact">Contact</a>
      </div>
      <div v-if="hasHomepageSection(homepage, 'portfolio_categories')">
        <h4>Portfolio</h4>
        <a
          v-for="gallery in galleries"
          :key="gallery.slug"
          href="/#portfolio"
        >{{ gallery.name }}</a>
      </div>
      <div>
        <h4>Information</h4>
        <a href="/services">Services</a>
        <a href="/faq">FAQs</a>
        <a href="/privacy-policy">Privacy policy</a>
        <a href="/terms">Terms of use</a>
        <button type="button" class="footer-cookie-button" @click="openCookiePreferences">Cookie settings</button>
      </div>
      <div>
        <h4>Let's connect</h4>
        <p>{{ locationText }}<br />{{ availabilityText }}</p>
        <a :href="`mailto:${contactEmail}`">Email me ↗</a>
        <a :href="instagramUrl" target="_blank" rel="noopener noreferrer">Instagram ↗</a>
        <a :href="facebookUrl" target="_blank" rel="noopener noreferrer">Facebook ↗</a>
      </div>
    </div>
    <div class="copyright">
      <span>{{ copyrightText }}</span>
      <span>Made with care · Auckland, New Zealand</span>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'
import { hasHomepageSection } from '../composables/useHomepageSection'

const props = defineProps({
  homepage: {
    type: Object,
    default: null,
  },
  loading: Boolean,
})

const galleries = computed(() =>
  props.homepage?.portfolio_galleries?.filter((gallery) => gallery.images?.length) || [],
)
const footerDescription = computed(() =>
  props.homepage?.settings?.footer_description ||
  'Honest photographs. Real connections. Stories worth keeping.'
)
const contactEmail = computed(() =>
  props.homepage?.settings?.contact_email || 'hello@billnatonio.photo'
)
const instagramUrl = computed(() =>
  props.homepage?.settings?.instagram_url || '#contact'
)
const facebookUrl = computed(() =>
  props.homepage?.settings?.facebook_url || 'https://www.facebook.com/billnatoniocreatives'
)
const copyrightText = computed(() =>
  props.homepage?.sections?.find((section) => section.key === 'footer')?.content?.copyright_text ||
  '© 2026 Bill Natonio Creatives'
)
const footer = computed(() =>
  props.homepage?.sections?.find((section) => section.key === 'footer')?.content || {}
)
const locationText = computed(() => footer.value.location_text || 'Auckland, New Zealand')
const availabilityText = computed(() => footer.value.availability_text || 'Available for travel')

const openCookiePreferences = () => {
  window.dispatchEvent(new CustomEvent('cookie-preferences-open'))
}
</script>
