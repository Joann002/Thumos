<template>
    <span :class="['chip', variantClass, sizeClass]">
        <slot />
        <button v-if="closable" type="button" class="chip__close" @click="$emit('close')">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                <path d="M12 4L4 12M4 4l8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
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
    closable: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['close']);

const variantClass = computed(() => `chip--${props.variant}`);
const sizeClass = computed(() => `chip--${props.size}`);
</script>

<style scoped>
.chip {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    border-radius: 999px;
    font-weight: 500;
}

.chip--sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.75rem;
}

.chip--md {
    padding: 0.375rem 1rem;
    font-size: 0.875rem;
}

.chip--lg {
    padding: 0.5rem 1.25rem;
    font-size: 1rem;
}

.chip--default {
    background: var(--surface-2);
    color: var(--text);
}

.chip--primary {
    background: var(--primary);
    color: white;
}

.chip--success {
    background: var(--success);
    color: white;
}

.chip--warning {
    background: var(--warning);
    color: white;
}

.chip--danger {
    background: var(--danger);
    color: white;
}

.chip__close {
    background: none;
    border: none;
    color: currentColor;
    cursor: pointer;
    padding: 0;
    display: flex;
    align-items: center;
    opacity: 0.7;
    transition: opacity 0.15s ease;
}

.chip__close:hover {
    opacity: 1;
}
</style>
