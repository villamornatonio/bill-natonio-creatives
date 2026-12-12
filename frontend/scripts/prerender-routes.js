import { mkdir, readFile, writeFile } from 'node:fs/promises'
import { dirname, resolve } from 'node:path'

import { errorPages, sitePages } from '../src/sitePages.js'

const dist = resolve('dist')
const siteUrl = (process.env.VITE_SITE_URL || 'https://billnatonio.photo').replace(/\/$/, '')
const template = await readFile(resolve(dist, 'index.html'), 'utf8')

const escapeAttribute = (value) => value
  .replaceAll('&', '&amp;')
  .replaceAll('"', '&quot;')
  .replaceAll('<', '&lt;')
  .replaceAll('>', '&gt;')

const replaceMetadata = (html, path, page, robots = 'index, follow, max-image-preview:large') => {
  const title = `${page.title} — Bill Natonio Creatives`
  const canonical = `${siteUrl}${path}`
  let output = html
    .replace(/<title>.*?<\/title>/s, `<title>${escapeAttribute(title)}</title>`)
    .replace(/<meta name="description" content="[^"]*"\s*\/?>/, `<meta name="description" content="${escapeAttribute(page.description)}" />`)
    .replace(/<link rel="canonical" href="[^"]*"\s*\/?>/, `<link rel="canonical" href="${canonical}" />`)
    .replace(/<meta name="robots" content="[^"]*"\s*\/?>/, `<meta name="robots" content="${robots}" />`)
    .replace(/<meta property="og:title" content="[^"]*"\s*\/?>/, `<meta property="og:title" content="${escapeAttribute(title)}" />`)
    .replace(/<meta property="og:description" content="[^"]*"\s*\/?>/, `<meta property="og:description" content="${escapeAttribute(page.description)}" />`)
    .replace(/<meta property="og:url" content="[^"]*"\s*\/?>/, `<meta property="og:url" content="${canonical}" />`)
    .replace(/<meta name="twitter:title" content="[^"]*"\s*\/?>/, `<meta name="twitter:title" content="${escapeAttribute(title)}" />`)
    .replace(/<meta name="twitter:description" content="[^"]*"\s*\/?>/, `<meta name="twitter:description" content="${escapeAttribute(page.description)}" />`)

  if (path === '/faq') {
    const faqSchema = {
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
    }
    output = output.replace(
      '</head>',
      `<script type="application/ld+json" data-page-structured-data="true">${JSON.stringify(faqSchema).replaceAll('<', '\\u003c')}</script></head>`,
    )
  }

  return output
}

const writeHtml = async (path, page, robots) => {
  const filename = path === '/500'
    ? '500.html'
    : path === '/maintenance'
      ? 'maintenance.html'
      : path === '/404'
        ? '404.html'
        : `${path.slice(1)}.html`
  const target = resolve(dist, filename)
  await mkdir(dirname(target), { recursive: true })
  await writeFile(target, replaceMetadata(template, path, page, robots))
}

for (const [path, page] of Object.entries(sitePages)) {
  await writeHtml(path, page)
}

for (const [path, page] of Object.entries(errorPages)) {
  await writeHtml(path, page, 'noindex, follow')
}

const notFound = {
  title: 'Page not found',
  description: 'The page you requested could not be found.',
}
await writeHtml('/404', notFound, 'noindex, follow')

const expectedRoutes = [
  ...Object.keys(sitePages),
  ...Object.keys(errorPages),
  '/404',
]

for (const path of expectedRoutes) {
  const filename = path === '/500'
    ? '500.html'
    : path === '/maintenance'
      ? 'maintenance.html'
      : path === '/404'
        ? '404.html'
        : `${path.slice(1)}.html`
  const html = await readFile(resolve(dist, filename), 'utf8')
  const canonical = `${siteUrl}${path === '/404' ? '/404' : path}`

  if (!html.includes(`<link rel="canonical" href="${canonical}"`)) {
    throw new Error(`Missing canonical metadata for ${path}`)
  }

  if (path === '/faq' && !html.includes('"@type":"FAQPage"')) {
    throw new Error('FAQ page is missing prerendered structured data')
  }

  if (!html.includes('https://billnatonio.photo/images/og-image.png')) {
    throw new Error(`Missing social preview image for ${path}`)
  }
}

console.log(`Prerendered ${Object.keys(sitePages).length + Object.keys(errorPages).length + 1} route documents.`)
