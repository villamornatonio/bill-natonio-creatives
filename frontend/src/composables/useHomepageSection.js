export const getHomepageSection = (homepage, key) =>
  homepage?.sections?.find((section) => section.key === key)?.content || {}

export const hasHomepageSection = (homepage, key) =>
  homepage?.sections?.some((section) => section.key === key) ?? false
