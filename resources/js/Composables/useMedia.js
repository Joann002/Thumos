import { ref, onMounted, onUnmounted } from 'vue';

export function useMedia(query) {
    const matches = ref(false);
    let mediaQuery;

    const updateMatches = (event) => {
        matches.value = event.matches;
    };

    onMounted(() => {
        mediaQuery = window.matchMedia(query);
        matches.value = mediaQuery.matches;
        mediaQuery.addEventListener('change', updateMatches);
    });

    onUnmounted(() => {
        if (mediaQuery) {
            mediaQuery.removeEventListener('change', updateMatches);
        }
    });

    return matches;
}

// Preset media queries
export function useDarkMode() {
    return useMedia('(prefers-color-scheme: dark)');
}

export function useReducedMotion() {
    return useMedia('(prefers-reduced-motion: reduce)');
}

export function useMobile() {
    return useMedia('(max-width: 768px)');
}
