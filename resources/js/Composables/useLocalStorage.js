import { ref, watch } from 'vue';

export function useLocalStorage(key, defaultValue = null) {
    const data = ref(defaultValue);

    // Load initial value
    const stored = localStorage.getItem(key);
    if (stored !== null) {
        try {
            data.value = JSON.parse(stored);
        } catch (e) {
            console.warn(`Failed to parse localStorage key "${key}":`, e);
        }
    }

    // Watch for changes and persist
    watch(
        data,
        (newValue) => {
            if (newValue === null) {
                localStorage.removeItem(key);
            } else {
                localStorage.setItem(key, JSON.stringify(newValue));
            }
        },
        { deep: true }
    );

    const remove = () => {
        localStorage.removeItem(key);
        data.value = defaultValue;
    };

    return {
        data,
        remove,
    };
}
