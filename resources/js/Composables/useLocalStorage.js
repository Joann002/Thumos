import { ref, watch } from 'vue';

export function useLocalStorage(key, defaultValue) {
    const data = ref(defaultValue);

    // Load from localStorage
    const stored = localStorage.getItem(key);
    if (stored) {
        try {
            data.value = JSON.parse(stored);
        } catch (e) {
            console.error('Failed to parse localStorage item:', e);
        }
    }

    // Watch for changes and save to localStorage
    watch(
        data,
        (newValue) => {
            localStorage.setItem(key, JSON.stringify(newValue));
        },
        { deep: true }
    );

    return data;
}
