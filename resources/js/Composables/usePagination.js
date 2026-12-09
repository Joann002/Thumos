import { ref, computed } from 'vue';

export function usePagination(items, itemsPerPage = 10) {
    const currentPage = ref(1);
    const perPage = ref(itemsPerPage);

    const totalPages = computed(() => {
        return Math.ceil(items.value.length / perPage.value);
    });

    const paginatedItems = computed(() => {
        const start = (currentPage.value - 1) * perPage.value;
        const end = start + perPage.value;
        return items.value.slice(start, end);
    });

    const goToPage = (page) => {
        if (page >= 1 && page <= totalPages.value) {
            currentPage.value = page;
        }
    };

    const nextPage = () => {
        goToPage(currentPage.value + 1);
    };

    const previousPage = () => {
        goToPage(currentPage.value - 1);
    };

    const hasNext = computed(() => currentPage.value < totalPages.value);
    const hasPrevious = computed(() => currentPage.value > 1);

    return {
        currentPage,
        perPage,
        totalPages,
        paginatedItems,
        goToPage,
        nextPage,
        previousPage,
        hasNext,
        hasPrevious,
    };
}
