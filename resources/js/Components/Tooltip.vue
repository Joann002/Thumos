<template>
    <div class="tooltip-wrapper" @mouseenter="show = true" @mouseleave="show = false">
        <slot />
        <Transition name="tooltip">
            <div v-if="show && content" :class="['tooltip', positionClass]">
                {{ content }}
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
    content: {
        type: String,
        required: true,
    },
    position: {
        type: String,
        default: 'top',
        validator: (value) => ['top', 'bottom', 'left', 'right'].includes(value),
    },
});

const show = ref(false);
const positionClass = computed(() => `tooltip--${props.position}`);
</script>

<style scoped>
.tooltip-wrapper {
    position: relative;
    display: inline-block;
}

.tooltip {
    position: absolute;
    background: var(--surface-3);
    color: var(--text);
    padding: 0.5rem 0.75rem;
    border-radius: var(--radius);
    font-size: 0.875rem;
    white-space: nowrap;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.tooltip--top {
    bottom: calc(100% + 0.5rem);
    left: 50%;
    transform: translateX(-50%);
}

.tooltip--bottom {
    top: calc(100% + 0.5rem);
    left: 50%;
    transform: translateX(-50%);
}

.tooltip--left {
    right: calc(100% + 0.5rem);
    top: 50%;
    transform: translateY(-50%);
}

.tooltip--right {
    left: calc(100% + 0.5rem);
    top: 50%;
    transform: translateY(-50%);
}

.tooltip-enter-active,
.tooltip-leave-active {
    transition: opacity 0.2s ease;
}

.tooltip-enter-from,
.tooltip-leave-to {
    opacity: 0;
}
</style>
