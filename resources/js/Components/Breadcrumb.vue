<template>
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol class="breadcrumb__list">
            <li v-for="(item, index) in items" :key="index" class="breadcrumb__item">
                <Link
                    v-if="item.href && index < items.length - 1"
                    :href="item.href"
                    class="breadcrumb__link"
                >
                    {{ item.label }}
                </Link>
                <span v-else class="breadcrumb__current">{{ item.label }}</span>
                <span v-if="index < items.length - 1" class="breadcrumb__separator">
                    {{ separator }}
                </span>
            </li>
        </ol>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    items: {
        type: Array,
        required: true,
    },
    separator: {
        type: String,
        default: '/',
    },
});
</script>

<style scoped>
.breadcrumb {
    padding: 1rem 0;
}

.breadcrumb__list {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    list-style: none;
    padding: 0;
    margin: 0;
}

.breadcrumb__item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.breadcrumb__link {
    color: var(--text-soft);
    text-decoration: none;
    transition: color 0.2s ease;
}

.breadcrumb__link:hover {
    color: var(--primary);
}

.breadcrumb__current {
    color: var(--text);
    font-weight: 500;
}

.breadcrumb__separator {
    color: var(--text-soft);
}
</style>
