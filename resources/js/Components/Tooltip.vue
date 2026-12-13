<template>
    <div class="tooltip-wrapper" @mouseenter="show" @mouseleave="hide">
        <slot />
        <Transition name="tooltip">
            <div
                v-if="isVisible"
                :class="['tooltip', `tooltip--${position}`]"
                role="tooltip"
            >
                {{ text }}
                <div class="tooltip__arrow" />
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    text: {
        type: String,
        required: true,
    },
    position: {
        type: String,
        default: 'top',
        validator: (value) => ['top', 'bottom', 'left', 'right'].includes(value),
    },
});

const isVisible = ref(false);

const show = () => {
    isVisible.value = true;
};

const hide = () => {
    isVisible.value = false;
};
</script>

<style scoped>
.tooltip-wrapper {
    position: relative;
    display: inline-block;
}

.tooltip {
    position: absolute;
    z-index: 1000;
    padding: 0.5rem 0.75rem;
    background: var(--surface-inverse);
    color: var(--text-inverse);
    font-size: 0.875rem;
    border-radius: var(--radius);
    white-space: nowrap;
    pointer-events: none;
}

.tooltip--top {
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-8px);
}

.tooltip--bottom {
    top: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(8px);
}

.tooltip--left {
    right: 100%;
    top: 50%;
    transform: translateY(-50%) translateX(-8px);
}

.tooltip--right {
    left: 100%;
    top: 50%;
    transform: translateY(-50%) translateX(8px);
}

.tooltip__arrow {
    position: absolute;
    width: 0;
    height: 0;
    border: 4px solid transparent;
}

.tooltip--top .tooltip__arrow {
    bottom: -8px;
    left: 50%;
    transform: translateX(-50%);
    border-top-color: var(--surface-inverse);
}

.tooltip--bottom .tooltip__arrow {
    top: -8px;
    left: 50%;
    transform: translateX(-50%);
    border-bottom-color: var(--surface-inverse);
}

.tooltip--left .tooltip__arrow {
    right: -8px;
    top: 50%;
    transform: translateY(-50%);
    border-left-color: var(--surface-inverse);
}

.tooltip--right .tooltip__arrow {
    left: -8px;
    top: 50%;
    transform: translateY(-50%);
    border-right-color: var(--surface-inverse);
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
