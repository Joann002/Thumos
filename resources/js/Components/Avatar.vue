<template>
    <div :class="['avatar', `avatar--${size}`]">
        <img
            v-if="src"
            :src="src"
            :alt="alt"
            class="avatar__image"
        />
        <div v-else class="avatar__placeholder">
            {{ initials }}
        </div>
        <span v-if="status" :class="['avatar__status', `avatar__status--${status}`]" />
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    src: {
        type: String,
        default: '',
    },
    alt: {
        type: String,
        default: 'Avatar',
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
    },
    name: {
        type: String,
        default: '',
    },
    status: {
        type: String,
        default: '',
        validator: (value) => ['', 'online', 'offline', 'away', 'busy'].includes(value),
    },
});

const initials = computed(() => {
    if (!props.name) return '?';
    
    const names = props.name.split(' ');
    if (names.length >= 2) {
        return (names[0][0] + names[1][0]).toUpperCase();
    }
    return names[0].substring(0, 2).toUpperCase();
});
</script>

<style scoped>
.avatar {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    overflow: hidden;
    background: var(--surface-2);
}

.avatar--sm {
    width: 32px;
    height: 32px;
    font-size: 0.75rem;
}

.avatar--md {
    width: 48px;
    height: 48px;
    font-size: 1rem;
}

.avatar--lg {
    width: 64px;
    height: 64px;
    font-size: 1.25rem;
}

.avatar--xl {
    width: 96px;
    height: 96px;
    font-size: 1.5rem;
}

.avatar__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar__placeholder {
    color: var(--text);
    font-weight: 600;
}

.avatar__status {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 25%;
    height: 25%;
    border-radius: 50%;
    border: 2px solid var(--background);
}

.avatar__status--online {
    background: var(--success);
}

.avatar__status--offline {
    background: var(--text-soft);
}

.avatar__status--away {
    background: var(--warning);
}

.avatar__status--busy {
    background: var(--danger);
}
</style>
