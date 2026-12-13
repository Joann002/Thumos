/**
 * Currency formatting utilities
 */

export function formatCurrency(amount, currency = 'USD', locale = 'en-US') {
    return new Intl.NumberFormat(locale, {
        style: 'currency',
        currency,
    }).format(amount);
}

export function parseCurrency(value) {
    if (typeof value === 'number') return value;
    
    // Remove currency symbols and formatting
    const cleaned = value.replace(/[^0-9.-]+/g, '');
    return parseFloat(cleaned) || 0;
}

export function formatNumber(number, decimals = 0, locale = 'en-US') {
    return new Intl.NumberFormat(locale, {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(number);
}

export function formatPercentage(value, decimals = 2) {
    return `${formatNumber(value * 100, decimals)}%`;
}

export function formatCompactNumber(number, locale = 'en-US') {
    return new Intl.NumberFormat(locale, {
        notation: 'compact',
        compactDisplay: 'short',
    }).format(number);
}
