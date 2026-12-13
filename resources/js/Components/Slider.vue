<template>
    <div class="slider">
        <label v-if="label" class="slider__label">
            {{ label }}
            <span v-if="showValue" class="slider__value">{{ modelValue }}</span>
        </label>
        <input
            type="range"
            :value="modelValue"
            :min="min"
            :max="max"
            :step="step"
            :disabled="disabled"
            @input="$emit('update:modelValue', Number($event.target.value))"
            class="slider__input"
        />
        <div v-if="showLabels" class="slider__labels">
            <span>{{ min }}</span>
            <span>{{ max }}</span>
        </div>
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: Number,
        required: true,
    },
    label: {
        type: String,
        default: '',
    },
    min: {
        type: Number,
        default: 0,
    },
    max: {
        type: Number,
        default: 100,
    },
    step: {
        type: Number,
        default: 1,
    },
    showValue: {
        type: Boolean,
        default: true,
    },
    showLabels: {
        type: Boolean,
        default: false,
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.slider {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.slider__label {
    display: flex;
    justify-content: space-between;
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text);
}

.slider__value {
    color: var(--primary);
}

.slider__input {
    width: 100%;
    height: 6px;
    border-radius: 999px;
    background: var(--surface-2);
    outline: none;
    -webkit-appearance: none;
}

.slider__input::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary);
    cursor: pointer;
}

.slider__input::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary);
    cursor: pointer;
    border: none;
}

.slider__input:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.slider__labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: var(--text-soft);
}
</style>
