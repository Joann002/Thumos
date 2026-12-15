<template>
    <div class="color-picker">
        <div class="color-picker__preview" :style="{ backgroundColor: modelValue }" @click="showPicker = !showPicker">
            <span class="color-picker__value">{{ modelValue }}</span>
        </div>
        <Transition name="fade">
            <div v-if="showPicker" class="color-picker__palette">
                <button
                    v-for="color in colors"
                    :key="color"
                    type="button"
                    class="color-picker__swatch"
                    :style="{ backgroundColor: color }"
                    :class="{ 'color-picker__swatch--selected': color === modelValue }"
                    @click="selectColor(color)"
                />
                <input
                    v-model="customColor"
                    type="color"
                    class="color-picker__input"
                    @input="selectColor(customColor)"
                />
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '#3b82f6',
    },
    colors: {
        type: Array,
        default: () => [
            '#ef4444', '#f59e0b', '#10b981', '#3b82f6', 
            '#6366f1', '#8b5cf6', '#ec4899', '#14b8a6',
        ],
    },
});

const emit = defineEmits(['update:modelValue']);

const showPicker = ref(false);
const customColor = ref(props.modelValue);

const selectColor = (color) => {
    emit('update:modelValue', color);
    showPicker.value = false;
};
</script>

<style scoped>
.color-picker {
    position: relative;
}

.color-picker__preview {
    width: 100%;
    height: 40px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.color-picker__value {
    color: white;
    font-size: 0.875rem;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
}

.color-picker__palette {
    position: absolute;
    top: 100%;
    left: 0;
    margin-top: 0.5rem;
    padding: 1rem;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.5rem;
    z-index: 10;
}

.color-picker__swatch {
    width: 40px;
    height: 40px;
    border: 2px solid transparent;
    border-radius: var(--radius);
    cursor: pointer;
    transition: transform 0.2s ease;
}

.color-picker__swatch:hover {
    transform: scale(1.1);
}

.color-picker__swatch--selected {
    border-color: var(--text);
}

.color-picker__input {
    grid-column: span 4;
    width: 100%;
    height: 40px;
    border: none;
    cursor: pointer;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
