<template>
    <div class="tabs">
        <div class="tabs__header">
            <button
                v-for="(tab, index) in tabs"
                :key="index"
                :class="['tabs__button', { 'tabs__button--active': modelValue === index }]"
                @click="$emit('update:modelValue', index)"
            >
                {{ tab }}
            </button>
        </div>
        <div class="tabs__content">
            <slot />
        </div>
    </div>
</template>

<script setup>
defineProps({
    tabs: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: Number,
        default: 0,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.tabs__header {
    display: flex;
    gap: 0.5rem;
    border-bottom: 2px solid var(--border);
    margin-bottom: 1.5rem;
}

.tabs__button {
    padding: 0.75rem 1.5rem;
    background: none;
    border: none;
    color: var(--text-soft);
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    position: relative;
    transition: color 0.2s ease;
}

.tabs__button:hover {
    color: var(--text);
}

.tabs__button--active {
    color: var(--primary);
}

.tabs__button--active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background: var(--primary);
}
</style>
