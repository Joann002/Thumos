<template>
    <div class="time-input">
        <label v-if="label" class="time-input__label">{{ label }}</label>
        <input
            type="time"
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
            :disabled="disabled"
            class="time-input__field"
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
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.time-input {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.time-input__label {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text);
}

.time-input__field {
    padding: 0.75rem 1rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
    font-size: 0.95rem;
    font-family: inherit;
    transition: border-color 0.15s ease;
}

.time-input__field:focus {
    outline: none;
    border-color: var(--primary);
}

.time-input__field:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
