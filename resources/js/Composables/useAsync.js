import { ref } from 'vue';

export function useAsync(asyncFunction) {
    const data = ref(null);
    const loading = ref(false);
    const error = ref(null);

    const execute = async (...args) => {
        loading.value = true;
        error.value = null;

        try {
            data.value = await asyncFunction(...args);
            return data.value;
        } catch (err) {
            error.value = err;
            throw err;
        } finally {
            loading.value = false;
        }
    };

    return {
        data,
        loading,
        error,
        execute,
    };
}
