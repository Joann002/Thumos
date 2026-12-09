<template>
    <div :class="['avatar', sizeClass]">
        <img v-if="src" :src="src" :alt="alt" class="avatar__image" />
        <span v-else class="avatar__initials">{{ initials }}</span>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    src: {
        type: String,
        default: null,
    },
    alt: {
        type: String,
        default: 'Avatar',
    },
    name: {
        type: String,
        default: '',
    },
    size: {
        type: String,
        default: 'md',
        validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value),
    },
});

const sizeClass = computed(() => `avatar--${props.size}`);

const initials = computed(() => {
    if (!props.name) return '?';
    return props.name
        .split(' ')
        .map((word) => word[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
});
</script>

<style scoped>
.avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    overflow: hidden;
    background: var(--primary);
    color: white;
    font-weight: 600;
}

.avatar--sm {
    width: 32px;
    height: 32px;
    font-size: 0.75rem;
}

.avatar--md {
    width: 40px;
    height: 40px;
    font-size: 0.875rem;
}

.avatar--lg {
    width: 56px;
    height: 56px;
    font-size: 1.125rem;
}

.avatar--xl {
    width: 80px;
    height: 80px;
    font-size: 1.5rem;
}

.avatar__image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar__initials {
    user-select: none;
}
</style>
