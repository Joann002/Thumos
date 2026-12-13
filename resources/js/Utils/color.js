/**
 * Color utility functions
 */

export function hexToRgb(hex) {
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result ? {
        r: parseInt(result[1], 16),
        g: parseInt(result[2], 16),
        b: parseInt(result[3], 16),
    } : null;
}

export function rgbToHex(r, g, b) {
    return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1);
}

export function lighten(color, amount) {
    const rgb = hexToRgb(color);
    if (!rgb) return color;

    const r = Math.min(255, rgb.r + amount);
    const g = Math.min(255, rgb.g + amount);
    const b = Math.min(255, rgb.b + amount);

    return rgbToHex(r, g, b);
}

export function darken(color, amount) {
    const rgb = hexToRgb(color);
    if (!rgb) return color;

    const r = Math.max(0, rgb.r - amount);
    const g = Math.max(0, rgb.g - amount);
    const b = Math.max(0, rgb.b - amount);

    return rgbToHex(r, g, b);
}

export function getContrastColor(hexColor) {
    const rgb = hexToRgb(hexColor);
    if (!rgb) return '#000000';

    // Calculate relative luminance
    const luminance = (0.299 * rgb.r + 0.587 * rgb.g + 0.114 * rgb.b) / 255;

    return luminance > 0.5 ? '#000000' : '#FFFFFF';
}

export function generateColorPalette(baseColor, count = 5) {
    const palette = [baseColor];
    const step = Math.floor(100 / count);

    for (let i = 1; i < count; i++) {
        if (i < count / 2) {
            palette.push(lighten(baseColor, step * i));
        } else {
            palette.push(darken(baseColor, step * (i - Math.floor(count / 2))));
        }
    }

    return palette;
}
