export function isFaqSelectedElsewhere(selectedIds, faqId, currentFaqId = "") {
  return Boolean(faqId && faqId !== currentFaqId && selectedIds.includes(faqId))
}
