<template>
    <label class="switch">
        <input
            type="checkbox"
            :checked="modelValue"
            @change="$emit('update:modelValue', $event.target.checked)"
            :disabled="disabled"
            class="switch__input"
        />
        <span class="switch__slider"></span>
        <span v-if="$slots.default" class="switch__label">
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
.switch {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    user-select: none;
}

.switch__input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.switch__slider {
    position: relative;
    width: 44px;
    height: 24px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 24px;
    transition: background 0.2s ease;
}

.switch__slider::before {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    left: 2px;
    top: 2px;
    background: var(--text);
    border-radius: 50%;
    transition: transform 0.2s ease;
}

.switch__input:checked + .switch__slider {
    background: var(--primary);
    border-color: var(--primary);
}

.switch__input:checked + .switch__slider::before {
    transform: translateX(20px);
    background: white;
}

.switch:has(.switch__input:disabled) {
    opacity: 0.6;
    cursor: not-allowed;
}

.switch__label {
    color: var(--text);
    font-size: 0.9rem;
}
</style>
