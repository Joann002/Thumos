<template>
    <Modal :show="show" @close="cancel">
        <div class="confirm-dialog">
            <div class="confirm-dialog__icon" v-if="variant">
                <svg v-if="variant === 'danger'" width="48" height="48" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                    <path d="M12 7v6M12 16h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h3 class="confirm-dialog__title">{{ title }}</h3>
            <p class="confirm-dialog__message">{{ message }}</p>
            <div class="confirm-dialog__actions">
                <button type="button" @click="cancel" class="btn btn--secondary">
                    {{ cancelText }}
                </button>
                <button type="button" @click="confirm" :class="['btn', buttonClass]">
                    {{ confirmText }}
                </button>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { computed } from 'vue';
import Modal from './Modal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    message: {
        type: String,
        required: true,
    },
    confirmText: {
        type: String,
        default: 'Confirm',
    },
    cancelText: {
        type: String,
        default: 'Cancel',
    },
    variant: {
        type: String,
        default: null,
        validator: (value) => ['danger', 'warning'].includes(value),
    },
});

const emit = defineEmits(['confirm', 'cancel']);

const buttonClass = computed(() => {
    if (props.variant === 'danger') return 'btn--danger';
    if (props.variant === 'warning') return 'btn--warning';
    return 'btn--primary';
});

const confirm = () => emit('confirm');
const cancel = () => emit('cancel');
</script>

<style scoped>
.confirm-dialog {
    padding: 1.5rem;
    text-align: center;
}

.confirm-dialog__icon {
    display: flex;
    justify-content: center;
    margin-bottom: 1rem;
    color: var(--danger);
}

.confirm-dialog__title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.75rem;
}

.confirm-dialog__message {
    color: var(--text-soft);
    margin-bottom: 1.5rem;
}

.confirm-dialog__actions {
    display: flex;
    gap: 0.75rem;
    justify-content: center;
}
</style>
