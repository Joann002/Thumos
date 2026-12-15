/**
 * Array utility functions
 */

export function chunk(array, size) {
    const chunks = [];
    for (let i = 0; i < array.length; i += size) {
        chunks.push(array.slice(i, i + size));
    }
    return chunks;
}

export function unique(array) {
    return [...new Set(array)];
}

export function shuffle(array) {
    const shuffled = [...array];
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    return shuffled;
}

export function groupBy(array, key) {
    return array.reduce((result, item) => {
        const group = typeof key === 'function' ? key(item) : item[key];
        (result[group] = result[group] || []).push(item);
        return result;
    }, {});
}

export function sortBy(array, key, order = 'asc') {
    return [...array].sort((a, b) => {
        const aVal = typeof key === 'function' ? key(a) : a[key];
        const bVal = typeof key === 'function' ? key(b) : b[key];
        
        if (aVal < bVal) return order === 'asc' ? -1 : 1;
        if (aVal > bVal) return order === 'asc' ? 1 : -1;
        return 0;
    });
}

export function findBy(array, key, value) {
    return array.find(item => item[key] === value);
}

export function pluck(array, key) {
    return array.map(item => item[key]);
}

export function sum(array, key = null) {
    if (key) {
        return array.reduce((sum, item) => sum + (item[key] || 0), 0);
    }
    return array.reduce((sum, val) => sum + val, 0);
}

export function average(array, key = null) {
    if (array.length === 0) return 0;
    return sum(array, key) / array.length;
}
