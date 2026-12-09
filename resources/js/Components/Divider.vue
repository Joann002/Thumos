<template>
    <div :class="['divider', { 'divider--vertical': vertical }]">
        <span v-if="$slots.default" class="divider__label">
            <slot />
        </span>
    </div>
</template>

<script setup>
defineProps({
    vertical: {
        type: Boolean,
        default: false,
    },
});
</script>

<style scoped>
.divider {
    display: flex;
    align-items: center;
    width: 100%;
    margin: 1.5rem 0;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

.divider__label {
    padding: 0 1rem;
    color: var(--text-soft);
    font-size: 0.875rem;
}

.divider--vertical {
    width: auto;
    height: 100%;
    flex-direction: column;
    margin: 0 1.5rem;
}

.divider--vertical::before,
.divider--vertical::after {
    width: 1px;
    height: auto;
}

.divider--vertical .divider__label {
    padding: 1rem 0;
}
</style>
