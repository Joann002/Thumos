<template>
    <div class="empty-state">
        <div v-if="icon" class="empty-state__icon" v-html="icon"></div>
        <h3 class="empty-state__title">{{ title }}</h3>
        <p v-if="description" class="empty-state__description">{{ description }}</p>
        <div v-if="$slots.action" class="empty-state__action">
            <slot name="action" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    icon: {
        type: String,
        default: null,
    },
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: null,
    },
});
</script>

<style scoped>
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 1rem;
    text-align: center;
}

.empty-state__icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state__title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.5rem;
}

.empty-state__description {
    color: var(--text-soft);
    font-size: 0.95rem;
    max-width: 400px;
    margin-bottom: 1.5rem;
}
</style>
