<template>
    <Card class="chart-card">
        <template #header>
            <div class="chart-card__header">
                <h3>{{ title }}</h3>
                <slot name="actions" />
            </div>
        </template>
        <div class="chart-card__body">
            <slot />
        </div>
    </Card>
</template>

<script setup>
import Card from './Card.vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
});
</script>

<style scoped>
.chart-card__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.chart-card__header h3 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text);
}

.chart-card__body {
    min-height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
