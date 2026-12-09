<template>
    <label class="checkbox">
        <input
            type="checkbox"
            :checked="modelValue"
            @change="$emit('update:modelValue', $event.target.checked)"
            :disabled="disabled"
            class="checkbox__input"
        />
        <span class="checkbox__label">
            <slot />
        </span>
    </label>
</template>

<script setup>
defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.checkbox {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    user-select: none;
}

.checkbox__input {
    cursor: pointer;
}

.checkbox__label {
    color: var(--text);
    font-size: 0.9rem;
}

.checkbox:has(.checkbox__input:disabled) {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
