<template>
    <tr :class="['table-row', { 'table-row--clickable': clickable }]" @click="handleClick">
        <slot />
    </tr>
</template>

<script setup>
const props = defineProps({
    clickable: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['click']);

const handleClick = (event) => {
    if (props.clickable) {
        emit('click', event);
    }
};
</script>

<style scoped>
.table-row {
    border-bottom: 1px solid var(--border);
    transition: background 0.15s ease;
}

.table-row--clickable {
    cursor: pointer;
}

.table-row--clickable:hover {
    background: var(--surface-2);
}
</style>
