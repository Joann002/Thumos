import { ref } from 'vue';

export function useClipboard() {
    const copied = ref(false);
    const error = ref(null);

    const copy = async (text) => {
        try {
            await navigator.clipboard.writeText(text);
            copied.value = true;
            error.value = null;

            // Reset copied state after 2 seconds
            setTimeout(() => {
                copied.value = false;
            }, 2000);

            return true;
        } catch (err) {
            error.value = err;
            copied.value = false;
            return false;
        }
    };

    const read = async () => {
        try {
            const text = await navigator.clipboard.readText();
            error.value = null;
            return text;
        } catch (err) {
            error.value = err;
            return null;
        }
    };

    return {
        copied,
        error,
        copy,
        read,
    };
}
