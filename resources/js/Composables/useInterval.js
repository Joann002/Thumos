import { ref, onMounted, onUnmounted } from 'vue';

export function useInterval(callback, delay = 1000) {
    const intervalId = ref(null);
    const isActive = ref(false);

    const start = () => {
        if (isActive.value) return;
        
        isActive.value = true;
        intervalId.value = setInterval(callback, delay);
    };

    const stop = () => {
        if (!isActive.value) return;
        
        clearInterval(intervalId.value);
        intervalId.value = null;
        isActive.value = false;
    };

    const reset = () => {
        stop();
        start();
    };

    onMounted(() => {
        start();
    });

    onUnmounted(() => {
        stop();
    });

    return {
        isActive,
        start,
        stop,
        reset,
    };
}
