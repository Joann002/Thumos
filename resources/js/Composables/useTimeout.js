import { ref, onUnmounted } from 'vue';

export function useTimeout(callback, delay) {
    const isActive = ref(false);
    let timeoutId = null;

    const start = () => {
        if (!isActive.value) {
            isActive.value = true;
            timeoutId = setTimeout(() => {
                callback();
                isActive.value = false;
            }, delay);
        }
    };

    const stop = () => {
        if (isActive.value && timeoutId) {
            clearTimeout(timeoutId);
            timeoutId = null;
            isActive.value = false;
        }
    };

    const restart = () => {
        stop();
        start();
    };

    onUnmounted(() => {
        stop();
    });

    return {
        isActive,
        start,
        stop,
        restart,
    };
}
