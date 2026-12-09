import { ref, computed } from 'vue';

export function useValidation(rules = {}) {
    const errors = ref({});
    const touched = ref({});

    const validate = (field, value) => {
        const fieldRules = rules[field];
        if (!fieldRules) return true;

        const fieldErrors = [];

        for (const rule of fieldRules) {
            const result = rule(value);
            if (result !== true) {
                fieldErrors.push(result);
            }
        }

        if (fieldErrors.length > 0) {
            errors.value[field] = fieldErrors[0];
            return false;
        } else {
            delete errors.value[field];
            return true;
        }
    };

    const validateAll = (values) => {
        let isValid = true;

        Object.keys(rules).forEach((field) => {
            const result = validate(field, values[field]);
            if (!result) {
                isValid = false;
            }
        });

        return isValid;
    };

    const touch = (field) => {
        touched.value[field] = true;
    };

    const reset = () => {
        errors.value = {};
        touched.value = {};
    };

    const hasError = (field) => {
        return !!errors.value[field];
    };

    const getError = (field) => {
        return errors.value[field];
    };

    const isValid = computed(() => Object.keys(errors.value).length === 0);

    return {
        errors,
        touched,
        validate,
        validateAll,
        touch,
        reset,
        hasError,
        getError,
        isValid,
    };
}

// Common validation rules
export const validationRules = {
    required: (message = 'This field is required') => (value) => {
        return !!value || message;
    },
    email: (message = 'Invalid email address') => (value) => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return !value || emailRegex.test(value) || message;
    },
    minLength: (min, message = `Minimum ${min} characters required`) => (value) => {
        return !value || value.length >= min || message;
    },
    maxLength: (max, message = `Maximum ${max} characters allowed`) => (value) => {
        return !value || value.length <= max || message;
    },
};
