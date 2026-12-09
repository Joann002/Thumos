import { ref, onMounted, onUnmounted } from 'vue';

export function useScroll() {
    const x = ref(0);
    const y = ref(0);

    const update = () => {
        x.value = window.scrollX;
        y.value = window.scrollY;
    };

    onMounted(() => {
        update();
        window.addEventListener('scroll', update, { passive: true });
    });

    onUnmounted(() => {
        window.removeEventListener('scroll', update);
    });

    const scrollTo = (options) => {
        window.scrollTo(options);
    };

    const scrollToTop = (smooth = true) => {
        window.scrollTo({
            top: 0,
            behavior: smooth ? 'smooth' : 'auto',
        });
    };

    return {
        x,
        y,
        scrollTo,
        scrollToTop,
    };
}
