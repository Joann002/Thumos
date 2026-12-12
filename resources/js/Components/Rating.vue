<template>
    <div class="rating">
        <button
            v-for="star in max"
            :key="star"
            type="button"
            :class="['rating__star', { 'rating__star--active': star <= modelValue }]"
            @click="$emit('update:modelValue', star)"
            :disabled="disabled"
        >
            ★
        </button>
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: Number,
        default: 0,
    },
    max: {
        type: Number,
        default: 5,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.rating {
    display: inline-flex;
    gap: 0.25rem;
}

.rating__star {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--border);
    cursor: pointer;
    transition: color 0.15s ease;
    padding: 0;
}

.rating__star:not(:disabled):hover {
    color: var(--warning);
}

.rating__star--active {
    color: var(--warning);
}

.rating__star:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}
</style>
