<template>
    <span :class="['status-badge', statusClass]">
        <span class="status-badge__dot"></span>
        <span class="status-badge__text">{{ text }}</span>
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
        validator: (value) => ['active', 'completed', 'paused', 'cancelled'].includes(value),
    },
});

const statusClass = computed(() => `status-badge--${props.status}`);

const text = computed(() => {
    const labels = {
        active: 'Active',
        completed: 'Completed',
        paused: 'Paused',
        cancelled: 'Cancelled',
    };
    return labels[props.status] || props.status;
});
</script>

<style scoped>
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    font-size: 0.875rem;
    font-weight: 500;
}

.status-badge__dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-badge--active {
    background: rgba(99, 102, 241, 0.1);
    color: var(--primary);
}

.status-badge--active .status-badge__dot {
    background: var(--primary);
}

.status-badge--completed {
    background: var(--success-soft);
    color: var(--success);
}

.status-badge--completed .status-badge__dot {
    background: var(--success);
}

.status-badge--paused {
    background: rgba(251, 191, 36, 0.1);
    color: var(--warning);
}

.status-badge--paused .status-badge__dot {
    background: var(--warning);
}

.status-badge--cancelled {
    background: var(--danger-soft);
    color: var(--danger);
}

.status-badge--cancelled .status-badge__dot {
    background: var(--danger);
}
</style>
