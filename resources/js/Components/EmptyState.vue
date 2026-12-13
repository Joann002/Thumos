<template>
    <div class="empty-state">
        <div class="empty-state__icon">
            <slot name="icon">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none">
                    <path d="M9 11H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2v-2m-6-9h6a2 2 0 012 2v6a2 2 0 01-2 2h-6a2 2 0 01-2-2V8a2 2 0 012-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </slot>
        </div>
        <h3 class="empty-state__title">{{ title }}</h3>
        <p class="empty-state__description">{{ description }}</p>
        <div v-if="$slots.action" class="empty-state__action">
            <slot name="action" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    description: {
        type: String,
        default: '',
    },
});
</script>

<style scoped>
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 1.5rem;
    text-align: center;
}

.empty-state__icon {
    color: var(--text-soft);
    margin-bottom: 1.5rem;
}

.empty-state__title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.5rem;
}

.empty-state__description {
    color: var(--text-soft);
    max-width: 400px;
    margin-bottom: 1.5rem;
}

.empty-state__action {
    margin-top: 1rem;
}
</style>
