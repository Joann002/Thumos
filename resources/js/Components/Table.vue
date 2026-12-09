<template>
    <div class="table-wrapper">
        <table class="table">
            <thead v-if="$slots.header" class="table__header">
                <slot name="header" />
            </thead>
            <tbody class="table__body">
                <slot />
            </tbody>
        </table>
    </div>
</template>

<script setup>
defineProps({
    striped: {
        type: Boolean,
        default: false,
    },
});
</script>

<style scoped>
.table-wrapper {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: var(--radius);
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table__header {
    background: var(--surface-2);
}

.table__header th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: var(--text);
    font-size: 0.875rem;
}

.table__body td {
    padding: 1rem;
    color: var(--text);
}
</style>
