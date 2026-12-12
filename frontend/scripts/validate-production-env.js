import { loadEnvFile } from 'node:process'
import { resolve } from 'node:path'

try {
  loadEnvFile(resolve('.env.production'))
} catch {
  // Vercel may provide production variables directly.
}

const required = [
  'VITE_API_URL',
  'VITE_SITE_URL',
  'VITE_RECAPTCHA_SITE_KEY',
]
const missing = required.filter((key) => !process.env[key]?.trim())

if (missing.length) {
  console.error(`Missing required production environment variables: ${missing.join(', ')}`)
  process.exit(1)
}

for (const key of ['VITE_API_URL', 'VITE_SITE_URL']) {
  try {
    const url = new URL(process.env[key])
    if (url.protocol !== 'https:') {
      throw new Error('must use HTTPS')
    }
  } catch (error) {
    console.error(`${key} must be a valid HTTPS URL (${error.message}).`)
    process.exit(1)
  }
}
