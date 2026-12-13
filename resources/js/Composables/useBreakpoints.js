import { ref, onMounted, onUnmounted, computed } from 'vue';

const breakpoints = {
    sm: 640,
    md: 768,
    lg: 1024,
    xl: 1280,
    '2xl': 1536,
};

export function useBreakpoints() {
    const width = ref(window.innerWidth);

    const updateWidth = () => {
        width.value = window.innerWidth;
    };

    onMounted(() => {
        window.addEventListener('resize', updateWidth);
    });

    onUnmounted(() => {
        window.removeEventListener('resize', updateWidth);
    });

    const isSm = computed(() => width.value >= breakpoints.sm);
    const isMd = computed(() => width.value >= breakpoints.md);
    const isLg = computed(() => width.value >= breakpoints.lg);
    const isXl = computed(() => width.value >= breakpoints.xl);
    const is2xl = computed(() => width.value >= breakpoints['2xl']);

    const current = computed(() => {
        if (is2xl.value) return '2xl';
        if (isXl.value) return 'xl';
        if (isLg.value) return 'lg';
        if (isMd.value) return 'md';
        if (isSm.value) return 'sm';
        return 'xs';
    });

    return {
        width,
        isSm,
        isMd,
        isLg,
        isXl,
        is2xl,
        current,
    };
}
