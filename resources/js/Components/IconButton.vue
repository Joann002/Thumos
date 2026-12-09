<template>
    <button
        :type="type"
        :disabled="disabled"
        :class="['icon-button', sizeClass, variantClass]"
        @click="$emit('click', $event)"
    >
        <slot />
    </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'button',
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value),
    },
    variant: {
        type: String,
        default: 'default',
        validator: (value) => ['default', 'primary', 'danger', 'ghost'].includes(value),
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['click']);

const sizeClass = computed(() => `icon-button--${props.size}`);
const variantClass = computed(() => `icon-button--${props.variant}`);
</script>

<style scoped>
.icon-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid;
    border-radius: var(--radius);
    cursor: pointer;
    transition: all 0.15s ease;
}

.icon-button--sm {
    width: 32px;
    height: 32px;
    font-size: 0.875rem;
}

.icon-button--md {
    width: 40px;
    height: 40px;
    font-size: 1rem;
}

.icon-button--lg {
    width: 48px;
    height: 48px;
    font-size: 1.25rem;
}

.icon-button--default {
    background: var(--surface-1);
    border-color: var(--border);
    color: var(--text);
}

.icon-button--default:hover:not(:disabled) {
    background: var(--surface-2);
}

.icon-button--primary {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}

.icon-button--primary:hover:not(:disabled) {
    opacity: 0.9;
}

.icon-button--danger {
    background: var(--danger);
    border-color: var(--danger);
    color: white;
}

.icon-button--danger:hover:not(:disabled) {
    opacity: 0.9;
}

.icon-button--ghost {
    background: transparent;
    border-color: transparent;
    color: var(--text-soft);
}

.icon-button--ghost:hover:not(:disabled) {
    background: var(--surface-2);
    color: var(--text);
}

.icon-button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
