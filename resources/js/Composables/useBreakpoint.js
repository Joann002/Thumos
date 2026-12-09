import { ref, computed, onMounted, onUnmounted } from 'vue';

const breakpoints = {
    sm: 640,
    md: 768,
    lg: 1024,
    xl: 1280,
    '2xl': 1536,
};

export function useBreakpoint() {
    const windowWidth = ref(window.innerWidth);

    const updateWidth = () => {
        windowWidth.value = window.innerWidth;
    };

    onMounted(() => {
        window.addEventListener('resize', updateWidth);
    });

    onUnmounted(() => {
        window.removeEventListener('resize', updateWidth);
    });

    const current = computed(() => {
        if (windowWidth.value >= breakpoints['2xl']) return '2xl';
        if (windowWidth.value >= breakpoints.xl) return 'xl';
        if (windowWidth.value >= breakpoints.lg) return 'lg';
        if (windowWidth.value >= breakpoints.md) return 'md';
        return 'sm';
    });

    const isSmaller = (breakpoint) => {
        return windowWidth.value < breakpoints[breakpoint];
    };

    const isLarger = (breakpoint) => {
        return windowWidth.value >= breakpoints[breakpoint];
    };

    return {
        current,
        isSmaller,
        isLarger,
        isMobile: computed(() => windowWidth.value < breakpoints.md),
        isTablet: computed(() => windowWidth.value >= breakpoints.md && windowWidth.value < breakpoints.lg),
        isDesktop: computed(() => windowWidth.value >= breakpoints.lg),
    };
}
