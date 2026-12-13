import { ref, onMounted, onUnmounted } from 'vue';

export function useIntersectionObserver(callback, options = {}) {
    const target = ref(null);
    const isIntersecting = ref(false);
    let observer = null;

    onMounted(() => {
        if (!target.value) return;

        observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                isIntersecting.value = entry.isIntersecting;
                
                if (entry.isIntersecting && callback) {
                    callback(entry);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px',
            ...options,
        });

        observer.observe(target.value);
    });

    onUnmounted(() => {
        if (observer) {
            observer.disconnect();
        }
    });

    return {
        target,
        isIntersecting,
    };
}
