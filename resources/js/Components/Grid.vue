<template>
    <div :class="['grid', colsClass, gapClass]">
        <slot />
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    cols: {
        type: [Number, String],
        default: 1,
    },
    gap: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
    },
});

const colsClass = computed(() => {
    if (typeof props.cols === 'number') {
        return `grid--cols-${props.cols}`;
    }
    return props.cols;
});

const gapClass = computed(() => `grid--gap-${props.gap}`);
</script>

<style scoped>
.grid {
    display: grid;
}

.grid--cols-1 { grid-template-columns: repeat(1, 1fr); }
.grid--cols-2 { grid-template-columns: repeat(2, 1fr); }
.grid--cols-3 { grid-template-columns: repeat(3, 1fr); }
.grid--cols-4 { grid-template-columns: repeat(4, 1fr); }
.grid--cols-5 { grid-template-columns: repeat(5, 1fr); }
.grid--cols-6 { grid-template-columns: repeat(6, 1fr); }

.grid--gap-sm { gap: 0.5rem; }
.grid--gap-md { gap: 1rem; }
.grid--gap-lg { gap: 1.5rem; }
.grid--gap-xl { gap: 2rem; }
</style>
