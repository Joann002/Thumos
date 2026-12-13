import { watch, onUnmounted } from 'vue';

export function useTitle(title) {
    const originalTitle = document.title;

    const updateTitle = (newTitle) => {
        if (typeof newTitle === 'string') {
            document.title = newTitle;
        } else if (newTitle.value) {
            document.title = newTitle.value;
        }
    };

    // If title is a ref, watch it for changes
    if (title && typeof title === 'object' && 'value' in title) {
        watch(title, (newTitle) => {
            updateTitle(newTitle);
        }, { immediate: true });
    } else {
        updateTitle(title);
    }

    // Restore original title on unmount
    onUnmounted(() => {
        document.title = originalTitle;
    });
}
