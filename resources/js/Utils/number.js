/**
 * Number utility functions
 */

export function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
}

export function random(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

export function round(value, decimals = 0) {
    const factor = Math.pow(10, decimals);
    return Math.round(value * factor) / factor;
}

export function percentage(value, total) {
    if (total === 0) return 0;
    return (value / total) * 100;
}

export function average(numbers) {
    if (numbers.length === 0) return 0;
    return numbers.reduce((sum, num) => sum + num, 0) / numbers.length;
}

export function sum(numbers) {
    return numbers.reduce((total, num) => total + num, 0);
}

export function formatBytes(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
}
