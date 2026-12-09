import { ref, watch } from 'vue';

export function useTheme() {
    const theme = ref(localStorage.getItem('theme') || 'light');

    const setTheme = (newTheme) => {
        theme.value = newTheme;
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    };

    const toggleTheme = () => {
        const newTheme = theme.value === 'light' ? 'dark' : 'light';
        setTheme(newTheme);
    };

    // Apply theme on mount
    if (theme.value) {
        document.documentElement.setAttribute('data-theme', theme.value);
    }

    watch(theme, (newTheme) => {
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    });

    return {
        theme,
        setTheme,
        toggleTheme,
    };
}
