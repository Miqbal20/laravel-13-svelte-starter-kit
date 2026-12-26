import { page, router } from '@inertiajs/svelte';
import { translate } from './messages';
import type { Locale, MessageKey } from './messages';

export type { Locale, MessageKey };

export function currentLocale(): Locale {
    return page.props.locale === 'id' ? 'id' : 'en';
}

export function t(
    key: MessageKey,
    params?: Record<string, string | number>,
): string {
    return translate(currentLocale(), key, params);
}

/** Saves the choice in a cookie, which the server reads on every request. */
export function setLocale(locale: Locale): void {
    document.cookie = `locale=${locale};path=/;max-age=31536000;SameSite=Lax`;
    document.documentElement.lang = locale;
    router.reload();
}
