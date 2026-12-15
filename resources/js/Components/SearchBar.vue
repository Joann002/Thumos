<template>
    <div class="search-bar">
        <div class="search-bar__input-wrapper">
            <Icon name="search" class="search-bar__icon" />
            <input
                v-model="searchQuery"
                type="text"
                :placeholder="placeholder"
                class="search-bar__input"
                @input="handleInput"
                @keydown.esc="clear"
            />
            <button
                v-if="searchQuery"
                @click="clear"
                class="search-bar__clear"
                type="button"
            >
                <Icon name="x" />
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import Icon from './Icon.vue';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Search...',
    },
    debounce: {
        type: Number,
        default: 300,
    },
});

const emit = defineEmits(['update:modelValue', 'search']);

const searchQuery = ref(props.modelValue);
let debounceTimer = null;

const handleInput = () => {
    clearTimeout(debounceTimer);
    
    debounceTimer = setTimeout(() => {
        emit('update:modelValue', searchQuery.value);
        emit('search', searchQuery.value);
    }, props.debounce);
};

const clear = () => {
    searchQuery.value = '';
    emit('update:modelValue', '');
    emit('search', '');
};
</script>

<style scoped>
.search-bar__input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.search-bar__icon {
    position: absolute;
    left: 1rem;
    color: var(--text-soft);
}

.search-bar__input {
    width: 100%;
    padding: 0.75rem 2.5rem 0.75rem 2.75rem;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    background: var(--surface);
    color: var(--text);
}

.search-bar__input:focus {
    outline: none;
    border-color: var(--primary);
}

.search-bar__clear {
    position: absolute;
    right: 0.5rem;
    padding: 0.25rem;
    background: none;
    border: none;
    color: var(--text-soft);
    cursor: pointer;
}
</style>
