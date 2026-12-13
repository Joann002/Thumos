<template>
    <div :class="['skeleton', `skeleton--${variant}`, { 'skeleton--animated': animated }]" :style="style" />
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    variant: {
        type: String,
        default: 'rect',
        validator: (value) => ['rect', 'circle', 'text'].includes(value),
    },
    width: {
        type: [String, Number],
        default: '100%',
    },
    height: {
        type: [String, Number],
        default: '20px',
    },
    animated: {
        type: Boolean,
        default: true,
    },
});

const style = computed(() => ({
    width: typeof props.width === 'number' ? `${props.width}px` : props.width,
    height: typeof props.height === 'number' ? `${props.height}px` : props.height,
}));
</script>

<style scoped>
.skeleton {
    background: var(--surface-2);
    border-radius: var(--radius);
}

.skeleton--circle {
    border-radius: 50%;
}

.skeleton--text {
    border-radius: 4px;
}

.skeleton--animated {
    animation: skeleton-loading 1.5s ease-in-out infinite;
    background: linear-gradient(
        90deg,
        var(--surface-2) 0%,
        var(--surface-3) 50%,
        var(--surface-2) 100%
    );
    background-size: 200% 100%;
}

@keyframes skeleton-loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}
</style>
