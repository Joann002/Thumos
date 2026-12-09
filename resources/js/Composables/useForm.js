import { reactive, computed } from 'vue';

export function useForm(initialValues = {}) {
    const form = reactive({
        ...initialValues,
        errors: {},
        processing: false,
        isDirty: false,
    });

    const hasErrors = computed(() => Object.keys(form.errors).length > 0);

    const setError = (field, message) => {
        form.errors[field] = message;
    };

    const clearError = (field) => {
        delete form.errors[field];
    };

    const clearErrors = () => {
        form.errors = {};
    };

    const reset = () => {
        Object.keys(initialValues).forEach((key) => {
            form[key] = initialValues[key];
        });
        form.errors = {};
        form.processing = false;
        form.isDirty = false;
    };

    const setErrors = (errors) => {
        form.errors = errors;
    };

    return {
        form,
        hasErrors,
        setError,
        clearError,
        clearErrors,
        setErrors,
        reset,
    };
}
