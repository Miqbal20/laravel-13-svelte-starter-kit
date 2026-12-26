export function initials(name: string): string {
    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((word) => word.charAt(0).toUpperCase())
        .join('');
}

export function greetingKey(hour: number) {
    if (hour < 12) {
        return 'greeting.morning';
    }

    return hour < 18 ? 'greeting.afternoon' : 'greeting.evening';
}

/** Formats a date for the interface language. */
export function formatDate(
    date: Date,
    locale: string,
    options: Intl.DateTimeFormatOptions,
): string {
    return new Intl.DateTimeFormat(
        locale === 'id' ? 'id-ID' : 'en-US',
        options,
    ).format(date);
}
