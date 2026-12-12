import { ref, onMounted, onUnmounted } from 'vue';

export function useInterval(callback, delay) {
    const isActive = ref(false);
    let intervalId = null;

    const start = () => {
        if (!isActive.value) {
            isActive.value = true;
            intervalId = setInterval(callback, delay);
        }
    };

    const stop = () => {
        if (isActive.value) {
            isActive.value = false;
            clearInterval(intervalId);
            intervalId = null;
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
