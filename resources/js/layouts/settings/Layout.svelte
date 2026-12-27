<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import { withConfirmedPassword } from '@/lib/confirm-password.svelte';
    import { currentUrlState } from '@/lib/currentUrl.svelte';
    import { t } from '@/lib/i18n';
    import type { MessageKey } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { index as activity } from '@/routes/activity';
    import { edit as editAppearance } from '@/routes/appearance';
    import { edit as editGeneral } from '@/routes/general';
    import { edit as editProfile } from '@/routes/profile';
    import { edit as editSecurity } from '@/routes/security';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const items: {
        labelKey: MessageKey;
        href: string;
        protected?: boolean;
    }[] = [
        { labelKey: 'settings.general', href: toUrl(editGeneral()) },
        { labelKey: 'settings.profile', href: toUrl(editProfile()) },
        {
            labelKey: 'settings.security',
            href: toUrl(editSecurity()),
            protected: true,
        },
        {
            labelKey: 'activityLog.title',
            href: toUrl(activity()),
            protected: true,
        },
        { labelKey: 'settings.appearance', href: toUrl(editAppearance()) },
    ];

    const url = currentUrlState();

    // Ask for the password in a dialog before leaving the current page.
    const openProtected = (event: MouseEvent, href: string) => {
        // Leave "open in new tab" clicks to the browser.
        if (event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }

        event.preventDefault();
        void withConfirmedPassword(() => router.visit(href));
    };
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
                {@const classes = `rounded-xl px-3 py-2.5 text-sm whitespace-nowrap focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden ${
                    active
                        ? 'bg-brand-50 font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300'
                        : 'font-medium text-slate-600 hover:bg-white dark:text-slate-400 dark:hover:bg-slate-800'
                }`}
                {#if item.protected}
                    <a
                        href={item.href}
                        aria-current={active ? 'page' : undefined}
                        class={classes}
                        onclick={(event) => openProtected(event, item.href)}
                    >
                        {t(item.labelKey)}
                    </a>
                {:else}
                    <Link
                        href={item.href}
                        aria-current={active ? 'page' : undefined}
                        class={classes}
                    >
                        {t(item.labelKey)}
                    </Link>
                {/if}
            {/each}
        </nav>

        <div class="min-w-0 flex-1 space-y-6">
            {@render children?.()}
        </div>
    </div>
</div>
