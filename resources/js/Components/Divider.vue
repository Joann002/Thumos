<template>
    <div :class="['divider', `divider--${orientation}`, { 'divider--with-text': $slots.default }]">
        <span v-if="$slots.default" class="divider__text">
            <slot />
        </span>
    </div>
</template>

<script setup>
defineProps({
    orientation: {
        type: String,
        default: 'horizontal',
        validator: (value) => ['horizontal', 'vertical'].includes(value),
    },
});
</script>

<style scoped>
.divider {
    display: flex;
    align-items: center;
    color: var(--text-soft);
}

.divider--horizontal {
    width: 100%;
    margin: 1.5rem 0;
}

.divider--horizontal::before,
.divider--horizontal::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

.divider--horizontal.divider--with-text::before {
    margin-right: 1rem;
}

.divider--horizontal.divider--with-text::after {
    margin-left: 1rem;
}

.divider--vertical {
    height: 100%;
    flex-direction: column;
    margin: 0 1.5rem;
}

.divider--vertical::before,
.divider--vertical::after {
    content: '';
    flex: 1;
    width: 1px;
    background: var(--border);
}

.divider--vertical.divider--with-text::before {
    margin-bottom: 1rem;
}

.divider--vertical.divider--with-text::after {
    margin-top: 1rem;
}

.divider__text {
    font-size: 0.875rem;
    white-space: nowrap;
}
</style>
