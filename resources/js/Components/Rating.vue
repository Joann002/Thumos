<template>
    <div class="rating">
        <button
            v-for="star in max"
            :key="star"
            type="button"
            :class="['rating__star', { 'rating__star--filled': star <= currentValue }]"
            @click="rate(star)"
            @mouseenter="hover(star)"
            @mouseleave="hover(0)"
            :disabled="readonly"
        >
            <Icon :name="star <= (hoverValue || currentValue) ? 'star-filled' : 'star'" />
        </button>
        <span v-if="showLabel" class="rating__label">
            {{ currentValue }} / {{ max }}
        </span>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import Icon from './Icon.vue';

const props = defineProps({
    modelValue: {
        type: Number,
        default: 0,
    },
    max: {
        type: Number,
        default: 5,
    },
    readonly: {
        type: Boolean,
        default: false,
    },
    showLabel: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['update:modelValue', 'change']);

const currentValue = ref(props.modelValue);
const hoverValue = ref(0);

const rate = (value) => {
    if (props.readonly) return;
    
    currentValue.value = value;
    emit('update:modelValue', value);
    emit('change', value);
};

const hover = (value) => {
    if (props.readonly) return;
    hoverValue.value = value;
};
</script>

<style scoped>
.rating {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
}

.rating__star {
    padding: 0.25rem;
    background: none;
    border: none;
    color: var(--text-soft);
    cursor: pointer;
    transition: color 0.2s ease;
}

.rating__star:not(:disabled):hover {
    color: var(--warning);
}

.rating__star--filled {
    color: var(--warning);
}

.rating__star:disabled {
    cursor: default;
}

.rating__label {
    margin-left: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-soft);
}
</style>
