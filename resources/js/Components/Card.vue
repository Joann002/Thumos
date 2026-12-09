<template>
    <div :class="['card', { 'card--hoverable': hoverable }]">
        <div v-if="$slots.header" class="card__header">
            <slot name="header" />
        </div>
        <div class="card__body">
            <slot />
        </div>
        <div v-if="$slots.footer" class="card__footer">
            <slot name="footer" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    hoverable: {
        type: Boolean,
        default: false,
    },
});
</script>

<style scoped>
.card {
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}

.card--hoverable {
    transition: all 0.2s ease;
    cursor: pointer;
}

.card--hoverable:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.card__header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--border);
}

.card__body {
    padding: 1.5rem;
}

.card__footer {
    padding: 1.25rem 1.5rem;
    border-top: 1px solid var(--border);
    background: var(--surface-0);
}
</style>
