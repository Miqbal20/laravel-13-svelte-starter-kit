export function initials(name: string): string {
    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((word) => word.charAt(0).toUpperCase())
        .join('');
}

/** A short "browser · system" label from a user agent, or an empty string. */
export function deviceName(userAgent: string): string {
    const find = (rules: [RegExp, string][]) =>
        rules.find(([pattern]) => pattern.test(userAgent))?.[1];

    // Order matters: Edge and Opera also say "Chrome", Chrome says "Safari".
    const browser = find([
        [/Edg\//, 'Edge'],
        [/OPR\//, 'Opera'],
        [/Firefox\//, 'Firefox'],
        [/Chrome\//, 'Chrome'],
        [/Safari\//, 'Safari'],
    ]);
    const system = find([
        [/Windows/, 'Windows'],
        [/Android/, 'Android'],
        [/iPhone|iPad/, 'iOS'],
        [/Mac OS X/, 'macOS'],
        [/Linux/, 'Linux'],
    ]);

    return [browser, system].filter(Boolean).join(' · ');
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

/** Formats a `YYYY-MM-DD` due date without shifting it across time zones. */
export function formatDueDate(date: string, locale: string): string {
    return formatDate(new Date(date), locale, {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        timeZone: 'UTC',
    });
}
