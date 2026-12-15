<template>
    <div :class="['spinner', `spinner--${size}`]">
        <svg class="spinner__svg" viewBox="0 0 50 50">
            <circle
                class="spinner__circle"
                cx="25"
                cy="25"
                r="20"
                fill="none"
                :stroke-width="strokeWidth"
            />
        </svg>
        <span v-if="$slots.default" class="spinner__text">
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
        validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
    },
});

const strokeWidth = computed(() => {
    const widths = { sm: 4, md: 3, lg: 2, xl: 2 };
    return widths[props.size];
});
</script>

<style scoped>
.spinner {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
}

.spinner--sm .spinner__svg { width: 20px; height: 20px; }
.spinner--md .spinner__svg { width: 40px; height: 40px; }
.spinner--lg .spinner__svg { width: 60px; height: 60px; }
.spinner--xl .spinner__svg { width: 80px; height: 80px; }

.spinner__svg {
    animation: rotate 2s linear infinite;
}

.spinner__circle {
    stroke: var(--primary);
    stroke-linecap: round;
    animation: dash 1.5s ease-in-out infinite;
}

.spinner__text {
    color: var(--text-soft);
    font-size: 0.875rem;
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
</style>
