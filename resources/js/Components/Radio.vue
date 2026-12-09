<template>
    <label class="radio">
        <input
            type="radio"
            :value="value"
            :checked="modelValue === value"
            @change="$emit('update:modelValue', value)"
            :disabled="disabled"
            class="radio__input"
        />
        <span class="radio__label">
            <slot />
        </span>
    </label>
</template>

<script setup>
defineProps({
    modelValue: {
        type: [String, Number, Boolean],
        default: null,
    },
    value: {
        type: [String, Number, Boolean],
        required: true,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.radio {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    user-select: none;
}

.radio__input {
    cursor: pointer;
}

.radio__label {
    color: var(--text);
    font-size: 0.9rem;
}

.radio:has(.radio__input:disabled) {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
