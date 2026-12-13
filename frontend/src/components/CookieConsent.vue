<template>
  <div v-if="visible" class="cookie-banner" role="dialog" aria-labelledby="cookie-title" aria-describedby="cookie-copy">
    <div class="cookie-banner-copy">
      <p class="cookie-banner-eyebrow">Your privacy</p>
      <h2 id="cookie-title">Cookies and site analytics</h2>
      <p id="cookie-copy">
        We use necessary browser storage for site security and request optional permission for anonymous
        analytics that help improve the website. No advertising or cross-site tracking cookies are used.
      </p>
      <a href="/privacy-policy">Read the privacy policy</a>
    </div>
    <div class="cookie-banner-actions">
      <button type="button" class="cookie-reject" @click="reject">Reject optional analytics</button>
      <button type="button" class="cookie-accept" @click="accept">Accept analytics</button>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import { getAnalyticsConsent, setAnalyticsConsent } from '../composables/useCookieConsent'
import { startAnalytics } from '../composables/useAnalytics'

const visible = ref(false)

const accept = () => {
  setAnalyticsConsent(true)
  visible.value = false
  startAnalytics()
}

const reject = () => {
  setAnalyticsConsent(false)
  visible.value = false
}

const openPreferences = () => {
  visible.value = true
}

onMounted(() => {
  const consent = getAnalyticsConsent()
  visible.value = consent === null

  if (consent === 'accepted') {
    startAnalytics()
  }

  window.addEventListener('cookie-preferences-open', openPreferences)
})

onUnmounted(() => {
  window.removeEventListener('cookie-preferences-open', openPreferences)
})
</script>
