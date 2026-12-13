<template>
    <div class="tabs">
        <div class="tabs__header">
            <button
                v-for="(tab, index) in tabs"
                :key="index"
                :class="['tabs__button', { 'tabs__button--active': activeTab === index }]"
                @click="activeTab = index"
            >
                {{ tab.label }}
            </button>
        </div>
        <div class="tabs__content">
            <slot :name="`tab-${activeTab}`" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    tabs: {
        type: Array,
        required: true,
    },
    defaultTab: {
        type: Number,
        default: 0,
    },
});

const activeTab = ref(props.defaultTab);
</script>

<style scoped>
.tabs__header {
    display: flex;
    border-bottom: 2px solid var(--border);
    gap: 0.5rem;
}

.tabs__button {
    padding: 0.75rem 1.5rem;
    background: none;
    border: none;
    color: var(--text-soft);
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

.tabs__content {
    padding: 1.5rem 0;
}
</style>
