<template>
    <div class="time-picker">
        <input
            v-model="time"
            type="time"
            class="time-picker__input"
            @change="handleChange"
        />
    </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const time = ref(props.modelValue);

watch(() => props.modelValue, (newValue) => {
    time.value = newValue;
});

const handleChange = () => {
    emit('update:modelValue', time.value);
    emit('change', time.value);
};
</script>

<style scoped>
.time-picker__input {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: var(--surface);
    color: var(--text);
    font-family: inherit;
    font-size: 1rem;
}

.time-picker__input:focus {
    outline: none;
    border-color: var(--primary);
}
</style>
