/**
 * Validation utility functions
 */

export function isEmail(value) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(value);
}

export function isUrl(value) {
    try {
        new URL(value);
        return true;
    } catch {
        return false;
    }
}

export function isRequired(value) {
    if (typeof value === 'string') {
        return value.trim().length > 0;
    }
    return value !== null && value !== undefined;
}

export function minLength(value, min) {
    return value.length >= min;
}

export function maxLength(value, max) {
    return value.length <= max;
}

export function isNumber(value) {
    return !isNaN(parseFloat(value)) && isFinite(value);
}

export function isInteger(value) {
    return Number.isInteger(Number(value));
}

export function inRange(value, min, max) {
    const num = Number(value);
    return num >= min && num <= max;
}
