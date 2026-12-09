<template>
    <span :class="['badge', variantClass, sizeClass]">
        <slot />
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'default',
        validator: (value) => ['default', 'primary', 'success', 'warning', 'danger'].includes(value),
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value),
    },
});

const variantClass = computed(() => `badge--${props.variant}`);
const sizeClass = computed(() => `badge--${props.size}`);
</script>

<style scoped>
.badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 500;
    border-radius: 999px;
    white-space: nowrap;
}

.badge--sm {
    padding: 0.125rem 0.5rem;
    font-size: 0.75rem;
}

.badge--md {
    padding: 0.25rem 0.75rem;
    font-size: 0.875rem;
}

.badge--lg {
    padding: 0.375rem 1rem;
    font-size: 1rem;
}

.badge--default {
    background: var(--surface-2);
    color: var(--text);
}

.badge--primary {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}

.badge--success {
    background: var(--success-soft);
    color: var(--success);
}

.badge--warning {
    background: rgba(251, 191, 36, 0.1);
    color: var(--warning);
}

.badge--danger {
    background: var(--danger-soft);
    color: var(--danger);
}
</style>
