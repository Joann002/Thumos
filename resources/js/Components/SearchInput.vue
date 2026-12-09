<template>
    <div class="search-input">
        <svg class="search-input__icon" width="20" height="20" viewBox="0 0 24 24" fill="none">
            <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
            <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <input
            type="text"
            :value="modelValue"
            @input="$emit('update:modelValue', $event.target.value)"
            :placeholder="placeholder"
            class="search-input__field"
        />
        <button
            v-if="modelValue"
            type="button"
            @click="$emit('update:modelValue', '')"
            class="search-input__clear"
        >
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M12 4L4 12M4 4l8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </button>
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Search...',
    },
});

defineEmits(['update:modelValue']);
</script>

<style scoped>
.search-input {
    position: relative;
    display: flex;
    align-items: center;
}

.search-input__icon {
    position: absolute;
    left: 1rem;
    color: var(--text-soft);
    pointer-events: none;
}

.search-input__field {
    width: 100%;
    padding: 0.75rem 3rem 0.75rem 3rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
    font-size: 0.95rem;
    transition: border-color 0.15s ease;
}

.search-input__field:focus {
    outline: none;
    border-color: var(--primary);
}

.search-input__clear {
    position: absolute;
    right: 0.75rem;
    padding: 0.25rem;
    background: none;
    border: none;
    color: var(--text-soft);
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.15s ease;
}

.search-input__clear:hover {
    background: var(--surface-2);
    color: var(--text);
}
</style>
