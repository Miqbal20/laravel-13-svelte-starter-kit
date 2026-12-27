<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { t } from '@/lib/i18n';
    import type { MessageKey } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { index as activity } from '@/routes/activity';
    import { edit as editAppearance } from '@/routes/appearance';
    import { edit as editProfile } from '@/routes/profile';
    import { edit as editSecurity } from '@/routes/security';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const items: { labelKey: MessageKey; href: string }[] = [
        { labelKey: 'settings.profile', href: toUrl(editProfile()) },
        { labelKey: 'settings.security', href: toUrl(editSecurity()) },
        { labelKey: 'activityLog.title', href: toUrl(activity()) },
        { labelKey: 'settings.appearance', href: toUrl(editAppearance()) },
    ];

    const url = currentUrlState();
</script>

<div class="mx-auto max-w-5xl px-4 py-8 sm:px-8">
    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
        {t('sidebar.settings')}
    </h1>
    <p class="mt-2 text-sm text-slate-500">{t('settings.intro')}</p>

    <div class="mt-8 flex flex-col gap-6 lg:flex-row lg:gap-10">
        <nav
            class="flex gap-1 overflow-x-auto lg:w-48 lg:shrink-0 lg:flex-col"
            aria-label={t('sidebar.settings')}
        >
            {#each items as item (item.href)}
                {@const active = url.isCurrentUrl(item.href, url.currentUrl)}
                <Link
                    href={item.href}
                    aria-current={active ? 'page' : undefined}
                    class="rounded-xl px-3 py-2.5 text-sm whitespace-nowrap focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden {active
                        ? 'bg-brand-50 font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300'
                        : 'font-medium text-slate-600 hover:bg-white dark:text-slate-400 dark:hover:bg-slate-800'}"
                >
                    {t(item.labelKey)}
                </Link>
            {/each}
        </nav>

        <div class="min-w-0 flex-1 space-y-6">
            {@render children?.()}
        </div>
    </div>
</div>
