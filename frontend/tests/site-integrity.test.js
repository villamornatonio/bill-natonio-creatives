import assert from 'node:assert/strict'
import { readFile, readdir } from 'node:fs/promises'
import { dirname, join } from 'node:path'
import test from 'node:test'
import { fileURLToPath } from 'node:url'

import { errorPageForPath, sitePages, validSitePaths } from '../src/sitePages.js'
import { hasHomepageSection } from '../src/composables/useHomepageSection.js'

const testDirectory = dirname(fileURLToPath(import.meta.url))
const root = join(testDirectory, '..')

test('all public site routes have unique SEO-ready content', () => {
  const titles = Object.values(sitePages).map((page) => page.title)

  assert.deepEqual(validSitePaths, ['/', '/services', '/faq', '/privacy-policy', '/terms'])
  assert.equal(new Set(titles).size, titles.length)

  for (const page of Object.values(sitePages)) {
    assert.ok(page.title)
    assert.ok(page.description.length >= 50)
    assert.ok(page.sections.length >= 4)
  }
})

test('index includes canonical, social, structured, and crawler metadata', async () => {
  const index = await readFile(join(root, 'index.html'), 'utf8')

  for (const requiredMarkup of [
    'rel="canonical"',
    'name="description"',
    'property="og:title"',
    'property="og:url"',
    'name="twitter:card"',
    'application/ld+json',
    'ProfessionalService',
  ]) {
    assert.match(index, new RegExp(requiredMarkup.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')))
  }
})

test('crawler files expose every public route', async () => {
  const robots = await readFile(join(root, 'public/robots.txt'), 'utf8')
  const sitemap = await readFile(join(root, 'public/sitemap.xml'), 'utf8')

  assert.match(robots, /User-agent: \*/)
  assert.match(robots, /Sitemap: https:\/\/billnatonio\.photo\/sitemap\.xml/)

  for (const path of validSitePaths) {
    assert.ok(sitemap.includes(`https://billnatonio.photo${path === '/' ? '/' : path}`))
  }
})

test('static internal links resolve to known routes or homepage sections', async () => {
  const componentsDirectory = join(root, 'src/components')
  const componentNames = await readdir(componentsDirectory)
  const componentFiles = await Promise.all(
    componentNames
      .filter((name) => name.endsWith('.vue'))
      .map((name) => readFile(join(componentsDirectory, name), 'utf8')),
  )
  const source = componentFiles.join('\n')
  const links = [...source.matchAll(/href=["'](\/[^"']*|\#[^"']+)["']/g)].map((match) => match[1])
  const validSectionIds = new Set(
    [...source.matchAll(/\bid=["']([^"']+)["']/g)].map((match) => match[1]),
  )

  assert.ok(links.length >= 12)

  for (const link of links) {
    const [path, hash] = link.split('#')
    const normalizedPath = path === '' ? '/' : path

    if (!hash) {
      assert.ok(validSitePaths.includes(normalizedPath), `Unknown internal path: ${link}`)
      continue
    }

    assert.ok(validSitePaths.includes(normalizedPath), `Unknown path in anchor: ${link}`)
    assert.ok(validSectionIds.has(hash), `Missing anchor target: ${link}`)
  }
})

test('production routes are explicit and unknown routes receive Vercel 404 handling', async () => {
  const config = JSON.parse(await readFile(join(root, 'vercel.json'), 'utf8'))
  const destinations = new Map(config.rewrites.map((rewrite) => [rewrite.source, rewrite.destination]))

  assert.equal(destinations.get('/services'), '/services.html')
  assert.equal(destinations.get('/faq'), '/faq.html')
  assert.equal(destinations.get('/privacy-policy'), '/privacy-policy.html')
  assert.equal(destinations.get('/terms'), '/terms.html')
  assert.equal(destinations.has('/:path*'), false)
  assert.equal(config.headers.some((entry) => entry.source === '/(.*)'), true)
})

test('production CSP permits configurable Laravel Cloud API origins only', async () => {
  const config = JSON.parse(await readFile(join(root, 'vercel.json'), 'utf8'))
  const globalHeaders = config.headers.find((entry) => entry.source === '/(.*)').headers
  const csp = globalHeaders.find((header) => header.key === 'Content-Security-Policy').value

  assert.match(csp, /connect-src 'self' https:\/\/\*\.laravel\.cloud/)
  assert.doesNotMatch(csp, /api\.billnatonio\.photo/)
})

test('homepage sections hidden by Filament are not considered visible', () => {
  const homepage = {
    sections: [
      { key: 'hero', content: {} },
      { key: 'about', content: {} },
    ],
  }

  assert.equal(hasHomepageSection(homepage, 'hero'), true)
  assert.equal(hasHomepageSection(homepage, 'latest_stories'), false)
  assert.equal(hasHomepageSection(null, 'hero'), false)
})

test('system error pages are branded, noindex-ready, and lead home', () => {
  for (const path of ['/500', '/maintenance']) {
    const page = errorPageForPath(path)
    assert.ok(page)
    assert.equal(page.action.href, '/')
    assert.match(page.action.label, /homepage/i)
  }

  assert.equal(validSitePaths.includes('/500'), false)
  assert.equal(validSitePaths.includes('/maintenance'), false)
})

test('analytics requires explicit cookie consent before creating visitor storage', async () => {
  const analytics = await readFile(join(root, 'src/composables/useAnalytics.js'), 'utf8')
  const consent = await readFile(join(root, 'src/composables/useCookieConsent.js'), 'utf8')
  const main = await readFile(join(root, 'src/main.js'), 'utf8')

  assert.match(analytics, /bnc_cookie_consent/)
  assert.match(analytics, /!== 'accepted'/)
  assert.match(consent, /removeItem\(visitorStorageKey\)/)
  assert.doesNotMatch(main, /startAnalytics\(\)/)
})
