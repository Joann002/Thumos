<template>
    <Transition name="toast">
        <div v-if="visible" :class="['toast', variantClass, positionClass]">
            <div class="toast__content">
                <span class="toast__message">{{ message }}</span>
            </div>
            <button v-if="closable" type="button" class="toast__close" @click="close">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M12 4L4 12M4 4l8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </Transition>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const props = defineProps({
    message: {
        type: String,
        required: true,
    },
    variant: {
        type: String,
        default: 'info',
        validator: (value) => ['info', 'success', 'warning', 'danger'].includes(value),
    },
    position: {
        type: String,
        default: 'top-right',
        validator: (value) => ['top-left', 'top-right', 'bottom-left', 'bottom-right'].includes(value),
    },
    duration: {
        type: Number,
        default: 3000,
    },
    closable: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['close']);

const visible = ref(false);
const variantClass = computed(() => `toast--${props.variant}`);
const positionClass = computed(() => `toast--${props.position}`);

const close = () => {
    visible.value = false;
    setTimeout(() => emit('close'), 300);
};

onMounted(() => {
    visible.value = true;
    if (props.duration > 0) {
        setTimeout(close, props.duration);
    }
});
</script>

<style scoped>
.toast {
    position: fixed;
    display: flex;
    align-items: center;
    gap: 1rem;
    min-width: 300px;
    padding: 1rem 1.25rem;
    background: var(--surface-1);
    border: 1px solid;
    border-radius: var(--radius);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 9999;
}

.toast--top-left {
    top: 1rem;
    left: 1rem;
}

.toast--top-right {
    top: 1rem;
    right: 1rem;
}

.toast--bottom-left {
    bottom: 1rem;
    left: 1rem;
}

.toast--bottom-right {
    bottom: 1rem;
    right: 1rem;
}

.toast--info {
    border-color: rgba(34, 211, 238, 0.3);
    color: var(--accent);
}

.toast--success {
    border-color: rgba(52, 211, 153, 0.3);
    color: var(--success);
}

.toast--warning {
    border-color: rgba(251, 191, 36, 0.3);
    color: var(--warning);
}

.toast--danger {
    border-color: rgba(248, 113, 113, 0.3);
    color: var(--danger);
}

.toast__content {
    flex: 1;
}

.toast__close {
    background: none;
    border: none;
    color: currentColor;
    cursor: pointer;
    padding: 0.25rem;
    border-radius: 4px;
    transition: background 0.15s ease;
}

.toast__close:hover {
    background: rgba(0, 0, 0, 0.1);
}

.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}

.toast-enter-from {
    opacity: 0;
    transform: translateY(-20px);
}

.toast-leave-to {
    opacity: 0;
    transform: translateY(20px);
}
</style>
