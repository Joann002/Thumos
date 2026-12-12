<template>
    <div :class="['container', sizeClass]">
        <slot />
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    size: {
        type: String,
        default: 'default',
        validator: (value) => ['sm', 'default', 'lg', 'xl', 'full'].includes(value),
    },
});

const sizeClass = computed(() => `container--${props.size}`);
</script>

<style scoped>
.container {
    width: 100%;
    margin: 0 auto;
    padding: 0 1rem;
}

.container--sm {
    max-width: 640px;
}

.container--default {
    max-width: 1024px;
}

.container--lg {
    max-width: 1280px;
}

.container--xl {
    max-width: 1536px;
}

.container--full {
    max-width: 100%;
}
</style>
