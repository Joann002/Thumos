<template>
    <div class="date-picker">
        <label v-if="label" class="date-picker__label">{{ label }}</label>
        <input
            type="date"
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
            :min="min"
            :max="max"
            :disabled="disabled"
            class="date-picker__input"
        />
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        default: '',
    },
    min: {
        type: String,
        default: null,
    },
    max: {
        type: String,
        default: null,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.date-picker {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.date-picker__label {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text);
}

.date-picker__input {
    padding: 0.75rem 1rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.15s ease;
}

.date-picker__input:focus {
    outline: none;
    border-color: var(--primary);
}

.date-picker__input:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
