<template>
    <nav v-if="totalPages > 1" class="pagination" role="navigation" aria-label="Pagination">
        <button
            type="button"
            :disabled="currentPage === 1"
            @click="goToPage(currentPage - 1)"
            class="pagination__button"
        >
            Previous
        </button>
        
        <div class="pagination__pages">
            <button
                v-for="page in visiblePages"
                :key="page"
                type="button"
                :class="['pagination__page', { 'pagination__page--active': page === currentPage }]"
                @click="goToPage(page)"
            >
                {{ page }}
            </button>
        </div>

        <button
            type="button"
            :disabled="currentPage === totalPages"
            @click="goToPage(currentPage + 1)"
            class="pagination__button"
        >
            Next
        </button>
    </nav>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    currentPage: {
        type: Number,
        required: true,
    },
    totalPages: {
        type: Number,
        required: true,
    },
    maxVisible: {
        type: Number,
        default: 5,
    },
});

const emit = defineEmits(['page-change']);

const visiblePages = computed(() => {
    const pages = [];
    const half = Math.floor(props.maxVisible / 2);
    let start = Math.max(1, props.currentPage - half);
    let end = Math.min(props.totalPages, start + props.maxVisible - 1);

    if (end - start + 1 < props.maxVisible) {
        start = Math.max(1, end - props.maxVisible + 1);
    }

    for (let i = start; i <= end; i++) {
        pages.push(i);
    }

    return pages;
});

const goToPage = (page) => {
    if (page >= 1 && page <= props.totalPages && page !== props.currentPage) {
        emit('page-change', page);
    }
};
</script>

<style scoped>
.pagination {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    justify-content: center;
    margin-top: 2rem;
}

.pagination__button,
.pagination__page {
    padding: 0.5rem 1rem;
    background: var(--surface-1);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
    cursor: pointer;
    transition: all 0.15s ease;
}

.pagination__button:hover:not(:disabled),
.pagination__page:hover {
    background: var(--surface-2);
}

.pagination__button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.pagination__pages {
    display: flex;
    gap: 0.25rem;
}

.pagination__page--active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}
</style>
