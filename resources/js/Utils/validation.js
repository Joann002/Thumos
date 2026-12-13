/**
 * Validation utility functions
 */

export function isEmail(email) {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

export function isUrl(url) {
    try {
        new URL(url);
        return true;
    } catch {
        return false;
    }
}

export function isStrongPassword(password) {
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
    const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
    return pattern.test(password);
}

export function isPhoneNumber(phone) {
    const pattern = /^[\d\s\-\+\(\)]+$/;
    return pattern.test(phone) && phone.replace(/\D/g, '').length >= 10;
}

export function isEmpty(value) {
    if (value === null || value === undefined) return true;
    if (typeof value === 'string') return value.trim() === '';
    if (Array.isArray(value)) return value.length === 0;
    if (typeof value === 'object') return Object.keys(value).length === 0;
    return false;
}

export function minLength(value, min) {
    return value && value.length >= min;
}

export function maxLength(value, max) {
    return value && value.length <= max;
}

export function isNumeric(value) {
    return !isNaN(parseFloat(value)) && isFinite(value);
}

export function isInteger(value) {
    return Number.isInteger(Number(value));
}

export function inRange(value, min, max) {
    const num = Number(value);
    return num >= min && num <= max;
}
