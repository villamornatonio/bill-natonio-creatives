const consentStorageKey = 'bnc_cookie_consent'
const visitorStorageKey = 'bnc_visitor_id'

export const getAnalyticsConsent = () => localStorage.getItem(consentStorageKey)

export const setAnalyticsConsent = (accepted) => {
  localStorage.setItem(consentStorageKey, accepted ? 'accepted' : 'rejected')

  if (!accepted) {
    localStorage.removeItem(visitorStorageKey)
  }

  window.dispatchEvent(new CustomEvent('analytics-consent-changed', {
    detail: { accepted },
  }))
}
