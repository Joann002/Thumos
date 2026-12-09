<template>
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <ol class="breadcrumbs__list">
            <li v-for="(item, index) in items" :key="index" class="breadcrumbs__item">
                <Link v-if="item.href && index < items.length - 1" :href="item.href" class="breadcrumbs__link">
                    {{ item.label }}
                </Link>
                <span v-else class="breadcrumbs__current">{{ item.label }}</span>
                <span v-if="index < items.length - 1" class="breadcrumbs__separator">/</span>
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
});
</script>

<style scoped>
.breadcrumbs__list {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    list-style: none;
    margin: 0;
    padding: 0;
}

.breadcrumbs__item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.breadcrumbs__link {
    color: var(--text-soft);
    font-size: 0.9rem;
    transition: color 0.15s ease;
}

.breadcrumbs__link:hover {
    color: var(--primary);
}

.breadcrumbs__current {
    color: var(--text);
    font-size: 0.9rem;
    font-weight: 500;
}

.breadcrumbs__separator {
    color: var(--muted);
    font-size: 0.9rem;
}
</style>
