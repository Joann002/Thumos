<template>
    <div :class="['skeleton', typeClass]" :style="style"></div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    type: {
        type: String,
        default: 'text',
        validator: (value) => ['text', 'circle', 'rect'].includes(value),
    },
    width: {
        type: String,
        default: null,
    },
    height: {
        type: String,
        default: null,
    },
});

const typeClass = computed(() => `skeleton--${props.type}`);

const style = computed(() => ({
    width: props.width,
    height: props.height,
}));
</script>

<style scoped>
.skeleton {
    background: linear-gradient(90deg, var(--surface-2) 25%, var(--surface-3) 50%, var(--surface-2) 75%);
    background-size: 200% 100%;
    animation: loading 1.5s ease-in-out infinite;
}

.skeleton--text {
    height: 1rem;
    border-radius: 4px;
    margin-bottom: 0.5rem;
}

.skeleton--circle {
    border-radius: 50%;
    width: 40px;
    height: 40px;
}

.skeleton--rect {
    border-radius: var(--radius);
    width: 100%;
    height: 200px;
}

@keyframes loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}
</style>
