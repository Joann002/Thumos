<template>
    <div class="color-picker">
        <label v-if="label" class="color-picker__label">{{ label }}</label>
        <div class="color-picker__container">
            <button
                v-for="color in colors"
                :key="color"
                type="button"
                @click="$emit('update:modelValue', color)"
                :class="['color-picker__swatch', { 'color-picker__swatch--active': modelValue === color }]"
                :style="{ backgroundColor: color }"
            >
                <svg v-if="modelValue === color" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M13 4L6 11L3 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: String,
        default: '#6366f1',
    },
    label: {
        type: String,
        default: '',
    },
    colors: {
        type: Array,
        default: () => [
            '#6366f1', // indigo
            '#8b5cf6', // purple
            '#ec4899', // pink
            '#ef4444', // red
            '#f59e0b', // amber
            '#10b981', // green
            '#14b8a6', // teal
            '#06b6d4', // cyan
            '#3b82f6', // blue
            '#6b7280', // gray
        ],
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.color-picker {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.color-picker__label {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text);
}

.color-picker__container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.color-picker__swatch {
    width: 36px;
    height: 36px;
    border: 2px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.color-picker__swatch:hover {
    transform: scale(1.1);
}

.color-picker__swatch--active {
    border-color: var(--text);
    transform: scale(1.1);
}
</style>
