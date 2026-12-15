import { onMounted, onUnmounted } from 'vue';

export function useKeyboard(handlers = {}) {
    const handleKeydown = (event) => {
        const key = event.key.toLowerCase();
        const ctrl = event.ctrlKey || event.metaKey;
        const shift = event.shiftKey;
        const alt = event.altKey;

        // Build key combination string
        let combo = '';
        if (ctrl) combo += 'ctrl+';
        if (shift) combo += 'shift+';
        if (alt) combo += 'alt+';
        combo += key;

        // Execute handler if exists
        if (handlers[combo]) {
            event.preventDefault();
            handlers[combo](event);
        }

        // Also check for simple key
        if (handlers[key] && !ctrl && !shift && !alt) {
            handlers[key](event);
        }
    };

    onMounted(() => {
        window.addEventListener('keydown', handleKeydown);
    });

    onUnmounted(() => {
        window.removeEventListener('keydown', handleKeydown);
    });

    return {
        handlers,
    };
}
