<script setup>
    import { nextTick, onMounted, onUnmounted } from 'vue'
    import { router } from '@inertiajs/vue3'
    import {
        clearPendingScrollTarget,
        getPendingScrollTarget,
        scrollToElement,
    } from '@/utils/scrollToElement'

    let scrollAttempt = 0
    let removeNavigateListener = null

    const wait = (delay) => new Promise((resolve) => window.setTimeout(resolve, delay))

    async function smoothScrollToHash() {
        const hashTarget = window.location.hash
            ? decodeURIComponent(window.location.hash.slice(1))
            : null
        const pendingTarget = getPendingScrollTarget()
        const targetId = hashTarget || pendingTarget

        if (!targetId) return

        const attempt = ++scrollAttempt

        // Product sections appear after ProductsMenu initializes its store.
        // Wait for the real target instead of racing the render with a timeout.
        for (let index = 0; index < 30; index += 1) {
            await nextTick()

            if (attempt !== scrollAttempt) return

            const element = document.getElementById(targetId)

            if (element) {
                scrollToElement(element)

                if (pendingTarget) {
                    clearPendingScrollTarget()
                }

                if (hashTarget) {
                    // Keep Inertia's history payload intact when cleaning the URL.
                    const urlWithoutHash = window.location.pathname + window.location.search
                    window.history.replaceState(window.history.state, '', urlWithoutHash)
                }

                return
            }

            await wait(50)
        }
    }

    onMounted(() => {
        smoothScrollToHash()

        removeNavigateListener = router.on('navigate', () => {
            smoothScrollToHash()
        })
    })

    onUnmounted(() => {
        scrollAttempt += 1

        if (typeof removeNavigateListener === 'function') {
            removeNavigateListener()
            removeNavigateListener = null
        }
    })
</script>

<template>
    <!-- Component without UI -->
</template>
