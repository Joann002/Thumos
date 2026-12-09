import { onMounted, onUnmounted } from 'vue';

export function useKeyboard(key, handler, options = {}) {
    const { ctrl = false, shift = false, alt = false } = options;

    const onKeyDown = (event) => {
        const matches =
            event.key.toLowerCase() === key.toLowerCase() &&
            (!ctrl || event.ctrlKey) &&
            (!shift || event.shiftKey) &&
            (!alt || event.altKey);

        if (matches) {
            event.preventDefault();
            handler(event);
        }
    };

    onMounted(() => {
        window.addEventListener('keydown', onKeyDown);
    });

    onUnmounted(() => {
        window.removeEventListener('keydown', onKeyDown);
    });
}

export function useEscape(handler) {
    useKeyboard('Escape', handler);
}

export function useEnter(handler) {
    useKeyboard('Enter', handler);
}
