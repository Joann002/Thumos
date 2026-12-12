<template>
    <div class="menu" ref="menuRef">
        <slot name="trigger" :toggle="toggle" />
        <Transition name="menu">
            <div v-if="isOpen" class="menu__content" :class="positionClass">
                <slot />
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    position: {
        type: String,
        default: 'bottom-right',
        validator: (value) => ['bottom-left', 'bottom-right', 'top-left', 'top-right'].includes(value),
    },
});

const isOpen = ref(false);
const menuRef = ref(null);

const positionClass = computed(() => `menu__content--${props.position}`);

const toggle = () => {
    isOpen.value = !isOpen.value;
};

const handleClickOutside = (event) => {
    if (menuRef.value && !menuRef.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
.menu {
    position: relative;
    display: inline-block;
}

.menu__content {
    position: absolute;
    min-width: 200px;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    overflow: hidden;
}

.menu__content--bottom-left {
    top: calc(100% + 0.5rem);
    left: 0;
}

.menu__content--bottom-right {
    top: calc(100% + 0.5rem);
    right: 0;
}

.menu__content--top-left {
    bottom: calc(100% + 0.5rem);
    left: 0;
}

.menu__content--top-right {
    bottom: calc(100% + 0.5rem);
    right: 0;
}

.menu-enter-active,
.menu-leave-active {
    transition: all 0.2s ease;
}

.menu-enter-from,
.menu-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
