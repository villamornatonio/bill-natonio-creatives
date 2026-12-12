<template>
  <section class="contact-section" id="contact">
    <div class="contact-intro">
      <div class="eyebrow">Let's make something memorable</div>
      <h2>Tell me about your plans.</h2>
      <p>Share a few details and I’ll get back to you as soon as possible.</p>
    </div>

    <form class="contact-form" @submit.prevent="submit">
      <div class="contact-field-row">
        <label>
          Name
          <input v-model.trim="form.name" type="text" name="name" autocomplete="name" required maxlength="120" />
        </label>
        <label>
          Email
          <input v-model.trim="form.email" type="email" name="email" autocomplete="email" required maxlength="255" />
        </label>
      </div>
      <div class="contact-field-row">
        <label>
          Phone <span>(optional)</span>
          <input v-model.trim="form.phone" type="tel" name="phone" autocomplete="tel" maxlength="40" />
        </label>
        <label>
          Subject <span>(optional)</span>
          <input v-model.trim="form.subject" type="text" name="subject" maxlength="160" />
        </label>
      </div>
      <label>
        Message
        <textarea v-model.trim="form.message" name="message" rows="6" required minlength="10" maxlength="5000"></textarea>
      </label>

      <label class="contact-honeypot" aria-hidden="true">
        Website
        <input v-model="form.website" type="text" name="website" tabindex="-1" autocomplete="off" />
      </label>

      <div v-if="status.message" class="contact-status" :class="status.type" role="status">
        {{ status.message }}
      </div>

      <button type="submit" :disabled="submitting || !siteKey">
        {{ submitting ? 'Sending…' : 'Send message' }}
      </button>
      <p v-if="!siteKey" class="contact-config-note">
        Message submission is unavailable until reCAPTCHA is configured.
      </p>
      <p class="recaptcha-notice">
        This form is protected by reCAPTCHA and the Google
        <a href="https://policies.google.com/privacy" rel="noreferrer">Privacy Policy</a> and
        <a href="https://policies.google.com/terms" rel="noreferrer">Terms of Service</a> apply.
      </p>
    </form>
  </section>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'

const siteKey = import.meta.env.VITE_RECAPTCHA_SITE_KEY || ''
const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000'
const submitting = ref(false)
const recaptchaReady = ref(false)
const form = reactive({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
  website: '',
})
const status = reactive({ type: '', message: '' })

const loadRecaptcha = () => {
  if (!siteKey || window.grecaptcha) {
    recaptchaReady.value = Boolean(window.grecaptcha)
    return
  }

  const script = document.createElement('script')
  script.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(siteKey)}`
  script.async = true
  script.defer = true
  script.onload = () => {
    window.grecaptcha.ready(() => {
      recaptchaReady.value = true
    })
  }
  script.onerror = () => {
    status.type = 'error'
    status.message = 'Security verification could not be loaded. Please refresh and try again.'
  }
  document.head.appendChild(script)
}

const getRecaptchaToken = () => new Promise((resolve, reject) => {
  if (!recaptchaReady.value || !window.grecaptcha) {
    reject(new Error('Security verification is still loading. Please try again.'))
    return
  }

  window.grecaptcha.ready(() => {
    window.grecaptcha.execute(siteKey, { action: 'contact' }).then(resolve).catch(reject)
  })
})

const submit = async () => {
  status.type = ''
  status.message = ''
  submitting.value = true

  try {
    const recaptchaToken = await getRecaptchaToken()
    const response = await fetch(`${apiUrl}/api/v1/contact`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ ...form, recaptcha_token: recaptchaToken }),
    })
    const data = await response.json()

    if (!response.ok) {
      const firstError = Object.values(data.errors || {}).flat()[0]
      throw new Error(firstError || data.message || 'Your message could not be sent.')
    }

    status.type = 'success'
    status.message = data.message
    Object.assign(form, {
      name: '',
      email: '',
      phone: '',
      subject: '',
      message: '',
      website: '',
    })
  } catch (error) {
    status.type = 'error'
    status.message = error.message || 'Your message could not be sent. Please try again.'
  } finally {
    submitting.value = false
  }
}

onMounted(loadRecaptcha)
</script>
