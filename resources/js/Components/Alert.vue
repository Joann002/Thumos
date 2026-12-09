<template>
    <div :class="['alert', variantClass]" role="alert">
        <div v-if="icon" class="alert__icon" v-html="icon"></div>
        <div class="alert__content">
            <slot />
        </div>
        <button v-if="dismissible" type="button" class="alert__close" @click="$emit('close')">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M12 4L4 12M4 4l8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'info',
        validator: (value) => ['info', 'success', 'warning', 'danger'].includes(value),
    },
    icon: {
        type: String,
        default: null,
    },
    dismissible: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['close']);

const variantClass = computed(() => `alert--${props.variant}`);
</script>

<style scoped>
.alert {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem;
    border-radius: var(--radius);
    border: 1px solid;
}

.alert--info {
    background: rgba(34, 211, 238, 0.1);
    border-color: rgba(34, 211, 238, 0.3);
    color: var(--accent);
}

.alert--success {
    background: var(--success-soft);
    border-color: rgba(52, 211, 153, 0.3);
    color: var(--success);
}

.alert--warning {
    background: rgba(251, 191, 36, 0.1);
    border-color: rgba(251, 191, 36, 0.3);
    color: var(--warning);
}

.alert--danger {
    background: var(--danger-soft);
    border-color: rgba(248, 113, 113, 0.3);
    color: var(--danger);
}

.alert__content {
    flex: 1;
}

.alert__close {
    background: none;
    border: none;
    color: currentColor;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: background 0.15s ease;
}

.alert__close:hover {
    background: rgba(0, 0, 0, 0.1);
}
</style>
