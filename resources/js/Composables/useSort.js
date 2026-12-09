import { ref, computed } from 'vue';

export function useSort(items, initialKey = null, initialDirection = 'asc') {
    const sortKey = ref(initialKey);
    const sortDirection = ref(initialDirection);

    const sortedItems = computed(() => {
        if (!sortKey.value) return items.value;

        const sorted = [...items.value].sort((a, b) => {
            const aVal = a[sortKey.value];
            const bVal = b[sortKey.value];

            if (aVal === bVal) return 0;

            let comparison = 0;
            if (typeof aVal === 'string') {
                comparison = aVal.localeCompare(bVal);
            } else {
                comparison = aVal < bVal ? -1 : 1;
            }

            return sortDirection.value === 'asc' ? comparison : -comparison;
        });

        return sorted;
    });

    const sort = (key) => {
        if (sortKey.value === key) {
            // Toggle direction
            sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
        } else {
            sortKey.value = key;
            sortDirection.value = 'asc';
        }
    };

    const resetSort = () => {
        sortKey.value = null;
        sortDirection.value = 'asc';
    };

    return {
        sortKey,
        sortDirection,
        sortedItems,
        sort,
        resetSort,
    };
}
