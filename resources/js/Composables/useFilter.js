import { ref, computed } from 'vue';

export function useFilter(items, initialFilters = {}) {
    const filters = ref(initialFilters);

    const filteredItems = computed(() => {
        return items.value.filter(item => {
            for (const [key, value] of Object.entries(filters.value)) {
                if (!value) continue;

                if (Array.isArray(value)) {
                    if (!value.includes(item[key])) return false;
                } else if (typeof value === 'string') {
                    const itemValue = String(item[key]).toLowerCase();
                    const filterValue = value.toLowerCase();
                    if (!itemValue.includes(filterValue)) return false;
                } else {
                    if (item[key] !== value) return false;
                }
            }
            return true;
        });
    });

    const setFilter = (key, value) => {
        filters.value[key] = value;
    };

    const clearFilter = (key) => {
        delete filters.value[key];
    };

    const clearAllFilters = () => {
        filters.value = {};
    };

    return {
        filters,
        filteredItems,
        setFilter,
        clearFilter,
        clearAllFilters,
    };
}
