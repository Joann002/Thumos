<template>
    <div class="stepper">
        <label v-if="label" class="stepper__label">{{ label }}</label>
        <div class="stepper__control">
            <button
                type="button"
                @click="decrement"
                :disabled="disabled || modelValue <= min"
                class="stepper__button"
            >
                −
            </button>
            <input
                type="number"
                :value="modelValue"
                :min="min"
                :max="max"
                :step="step"
                :disabled="disabled"
                @input="handleInput"
                class="stepper__input"
            />
            <button
                type="button"
                @click="increment"
                :disabled="disabled || modelValue >= max"
                class="stepper__button"
            >
                +
            </button>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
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
    disabled: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue']);

const increment = () => {
    const newValue = props.modelValue + props.step;
    if (newValue <= props.max) {
        emit('update:modelValue', newValue);
    }
};

const decrement = () => {
    const newValue = props.modelValue - props.step;
    if (newValue >= props.min) {
        emit('update:modelValue', newValue);
    }
};

const handleInput = (event) => {
    const value = Number(event.target.value);
    if (value >= props.min && value <= props.max) {
        emit('update:modelValue', value);
    }
};
</script>

<style scoped>
.stepper {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stepper__label {
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--text);
}

.stepper__control {
    display: flex;
    align-items: center;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}

.stepper__button {
    width: 40px;
    height: 40px;
    background: var(--surface-2);
    border: none;
    color: var(--text);
    font-size: 1.25rem;
    cursor: pointer;
    transition: background 0.15s ease;
}

.stepper__button:hover:not(:disabled) {
    background: var(--surface-3);
}

.stepper__button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.stepper__input {
    flex: 1;
    text-align: center;
    border: none;
    padding: 0.5rem;
    font-size: 1rem;
    background: var(--surface-1);
    color: var(--text);
}

.stepper__input::-webkit-outer-spin-button,
.stepper__input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.stepper__input[type=number] {
    -moz-appearance: textfield;
}
</style>
