<template>
    <div class="collapsible">
        <button
            type="button"
            class="collapsible__trigger"
            @click="isOpen = !isOpen"
            :aria-expanded="isOpen"
        >
            <slot name="trigger">
                <span>{{ title }}</span>
            </slot>
            <svg
                :class="['collapsible__icon', { 'collapsible__icon--open': isOpen }]"
                width="20"
                height="20"
                viewBox="0 0 20 20"
                fill="none"
            >
                <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <Transition
            name="collapsible"
            @enter="onEnter"
            @after-enter="onAfterEnter"
            @leave="onLeave"
        >
            <div v-if="isOpen" class="collapsible__content">
                <div class="collapsible__inner">
                    <slot />
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
});

const isOpen = ref(false);

const onEnter = (el) => {
    el.style.height = '0';
    el.offsetHeight; // Force reflow
    el.style.height = el.scrollHeight + 'px';
};

const onAfterEnter = (el) => {
    el.style.height = 'auto';
};

const onLeave = (el) => {
    el.style.height = el.scrollHeight + 'px';
    el.offsetHeight; // Force reflow
    el.style.height = '0';
};
</script>

<style scoped>
.collapsible__trigger {
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    cursor: pointer;
    transition: background 0.15s ease;
}

.collapsible__trigger:hover {
    background: var(--surface-2);
}

.collapsible__icon {
    color: var(--text-soft);
    transition: transform 0.3s ease;
}

.collapsible__icon--open {
    transform: rotate(180deg);
}

.collapsible__content {
    overflow: hidden;
    transition: height 0.3s ease;
}

.collapsible__inner {
    padding: 1rem;
    border: 1px solid var(--border);
    border-top: none;
    border-radius: 0 0 var(--radius) var(--radius);
}
</style>
