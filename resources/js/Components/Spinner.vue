<template>
    <div :class="['spinner', sizeClass]" role="status">
        <svg class="spinner__svg" viewBox="0 0 50 50">
            <circle class="spinner__circle" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
        </svg>
        <span v-if="$slots.default" class="spinner__label">
            <slot />
        </span>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg'].includes(value),
    },
});

const sizeClass = computed(() => `spinner--${props.size}`);
</script>

<style scoped>
.spinner {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.spinner__svg {
    animation: rotate 2s linear infinite;
}

.spinner--sm .spinner__svg {
    width: 20px;
    height: 20px;
}

.spinner--md .spinner__svg {
    width: 32px;
    height: 32px;
}

.spinner--lg .spinner__svg {
    width: 48px;
    height: 48px;
}

.spinner__circle {
    stroke: var(--primary);
    stroke-linecap: round;
    animation: dash 1.5s ease-in-out infinite;
}

@keyframes rotate {
    100% {
        transform: rotate(360deg);
    }
}

@keyframes dash {
    0% {
        stroke-dasharray: 1, 150;
        stroke-dashoffset: 0;
    }
    50% {
        stroke-dasharray: 90, 150;
        stroke-dashoffset: -35;
    }
    100% {
        stroke-dasharray: 90, 150;
        stroke-dashoffset: -124;
    }
}

.spinner__label {
    color: var(--text-soft);
    font-size: 0.875rem;
}
</style>
