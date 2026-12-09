import { ref, onMounted, onUnmounted } from 'vue';

export function useIntersectionObserver(options = {}) {
    const target = ref(null);
    const isIntersecting = ref(false);
    let observer = null;

    const defaultOptions = {
        threshold: 0.1,
        rootMargin: '0px',
        ...options,
    };

    onMounted(() => {
        if (!target.value) return;

        observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                isIntersecting.value = entry.isIntersecting;
            });
        }, defaultOptions);

        observer.observe(target.value);
    });

    onUnmounted(() => {
        if (observer && target.value) {
            observer.unobserve(target.value);
            observer.disconnect();
        }
    });

    return {
        target,
        isIntersecting,
    };
}
