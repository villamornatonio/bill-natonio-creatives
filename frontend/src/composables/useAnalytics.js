const visitorStorageKey = 'bnc_visitor_id'
const flushIntervalMs = 15_000
const maximumBatchSize = 20

const getVisitorId = () => {
  let visitorId = localStorage.getItem(visitorStorageKey)

  if (!visitorId) {
    visitorId = crypto.randomUUID()
    localStorage.setItem(visitorStorageKey, visitorId)
  }

  return visitorId
}

export const startAnalytics = () => {
  if (
    import.meta.env.VITE_ANALYTICS_ENABLED === 'false'
    || navigator.doNotTrack === '1'
    || window.doNotTrack === '1'
  ) {
    return
  }

  const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000'
  const visitorId = getVisitorId()
  const queuedEvents = []
  let lastTrackedPath = ''

  const trackPageView = () => {
    const path = `${window.location.pathname}${window.location.hash}`

    if (path === lastTrackedPath) {
      return
    }

    lastTrackedPath = path
    queuedEvents.push({
      path,
      referrer: document.referrer || null,
      occurred_at: new Date().toISOString(),
    })

    if (queuedEvents.length >= maximumBatchSize) {
      flush()
    }
  }

  const flush = async () => {
    if (queuedEvents.length === 0) {
      return
    }

    const events = queuedEvents.splice(0, maximumBatchSize)
    const endpoint = `${apiUrl}/api/v1/analytics`
    const payload = JSON.stringify({ visitor_id: visitorId, events })

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        credentials: 'omit',
        headers: {
          Accept: 'application/json',
          'Content-Type': 'application/json',
        },
        body: payload,
        keepalive: true,
      })

      if (!response.ok) {
        queuedEvents.unshift(...events)
      }
    } catch {
      queuedEvents.unshift(...events)
    }
  }

  window.addEventListener('hashchange', trackPageView)
  window.addEventListener('pagehide', flush)
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
      flush()
    }
  })

  trackPageView()
  window.setInterval(flush, flushIntervalMs)
}
