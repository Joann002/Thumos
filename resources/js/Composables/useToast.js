import { ref } from 'vue';

const toasts = ref([]);
let nextId = 0;

export function useToast() {
    const show = (message, options = {}) => {
        const toast = {
            id: nextId++,
            message,
            variant: options.variant || 'info',
            duration: options.duration || 3000,
        };

        toasts.value.push(toast);

        if (toast.duration > 0) {
            setTimeout(() => {
                remove(toast.id);
            }, toast.duration);
        }

        return toast.id;
    };

    const remove = (id) => {
        const index = toasts.value.findIndex((t) => t.id === id);
        if (index !== -1) {
            toasts.value.splice(index, 1);
        }
    };

    const success = (message, options = {}) => {
        return show(message, { ...options, variant: 'success' });
    };

    const error = (message, options = {}) => {
        return show(message, { ...options, variant: 'danger' });
    };

    const warning = (message, options = {}) => {
        return show(message, { ...options, variant: 'warning' });
    };

    const info = (message, options = {}) => {
        return show(message, { ...options, variant: 'info' });
    };

    return {
        toasts,
        show,
        remove,
        success,
        error,
        warning,
        info,
    };
}
