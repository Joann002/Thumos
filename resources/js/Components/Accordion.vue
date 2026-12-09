<template>
    <div class="accordion">
        <button
            type="button"
            class="accordion__trigger"
            @click="isOpen = !isOpen"
        >
            <span class="accordion__title">{{ title }}</span>
            <svg
                :class="['accordion__icon', { 'accordion__icon--open': isOpen }]"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
            >
                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <Transition name="accordion">
            <div v-if="isOpen" class="accordion__content">
                <slot />
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    title: {
        type: String,
        required: true,
    },
});

const isOpen = ref(false);
</script>

<style scoped>
.accordion {
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}

.accordion__trigger {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    background: var(--surface-1);
    border: none;
    cursor: pointer;
    transition: background 0.15s ease;
}

.accordion__trigger:hover {
    background: var(--surface-2);
}

.accordion__title {
    font-weight: 600;
    color: var(--text);
}

.accordion__icon {
    color: var(--text-soft);
    transition: transform 0.3s ease;
}

.accordion__icon--open {
    transform: rotate(180deg);
}

.accordion__content {
    padding: 1rem 1.25rem;
    border-top: 1px solid var(--border);
}

.accordion-enter-active,
.accordion-leave-active {
    transition: all 0.3s ease;
}

.accordion-enter-from,
.accordion-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
