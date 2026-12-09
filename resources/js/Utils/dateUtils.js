/**
 * Format date to readable string
 */
export function formatDate(date, format = 'long') {
    const d = new Date(date);
    
    if (format === 'short') {
        return d.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
        });
    }
    
    if (format === 'long') {
        return d.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    }
    
    return d.toLocaleDateString();
}

/**
 * Get relative time string
 */
export function getRelativeTime(date) {
    const now = new Date();
    const target = new Date(date);
    const diffMs = now - target;
    const diffSecs = Math.floor(diffMs / 1000);
    const diffMins = Math.floor(diffSecs / 60);
    const diffHours = Math.floor(diffMins / 60);
    const diffDays = Math.floor(diffHours / 24);

    if (diffDays > 7) {
        return formatDate(date, 'short');
    }
    if (diffDays > 0) {
        return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
    }
    if (diffHours > 0) {
        return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
    }
    if (diffMins > 0) {
        return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
    }
    return 'Just now';
}

/**
 * Check if date is today
 */
export function isToday(date) {
    const today = new Date();
    const target = new Date(date);
    return today.toDateString() === target.toDateString();
}

/**
 * Get start of week
 */
export function getStartOfWeek(date = new Date()) {
    const d = new Date(date);
    const day = d.getDay();
    const diff = d.getDate() - day;
    return new Date(d.setDate(diff));
}

/**
 * Get end of week
 */
export function getEndOfWeek(date = new Date()) {
    const d = getStartOfWeek(date);
    d.setDate(d.getDate() + 6);
    return d;
}
