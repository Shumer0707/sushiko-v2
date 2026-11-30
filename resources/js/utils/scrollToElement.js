const pendingTargetKey = 'sushiko_pending_scroll_target'

export const getStickyHeaderOffset = (gap = 16) => {
    const stickyHeader = document.querySelector('[data-sticky-header]')
    const headerHeight = stickyHeader instanceof HTMLElement ? stickyHeader.offsetHeight : 100

    return headerHeight + gap
}

export const scrollToElement = (element, behavior = 'smooth') => {
    const elementPosition = element.getBoundingClientRect().top
    const offsetPosition = elementPosition + window.scrollY - getStickyHeaderOffset()

    window.scrollTo({
        top: Math.max(0, offsetPosition),
        behavior,
    })
}

export const setPendingScrollTarget = (targetId) => {
    window.sessionStorage.setItem(pendingTargetKey, targetId)
}

export const getPendingScrollTarget = () => window.sessionStorage.getItem(pendingTargetKey)

export const clearPendingScrollTarget = () => {
    window.sessionStorage.removeItem(pendingTargetKey)
}
