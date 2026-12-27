<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import type { Snippet } from 'svelte';
    import LanguageToggle from '@/components/nova/LanguageToggle.svelte';
    import NovaLogo from '@/components/nova/NovaLogo.svelte';
    import ThemeToggle from '@/components/nova/ThemeToggle.svelte';
    import { t } from '@/lib/i18n';
    import type { MessageKey } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { home } from '@/routes';

    let {
        titleKey,
        descriptionKey,
        eyebrowKey,
        children,
    }: {
        titleKey?: MessageKey;
        descriptionKey?: MessageKey;
        eyebrowKey?: MessageKey;
        children?: Snippet;
    } = $props();

    const year = new Date().getFullYear();
    const focusRing =
        'rounded-xl focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden';
</script>

<div
    class="grid min-h-screen bg-slate-50 text-slate-900 lg:grid-cols-2 dark:bg-slate-950 dark:text-slate-100"
>
    <aside
        class="relative hidden overflow-hidden bg-slate-950 p-12 text-white lg:flex lg:flex-col lg:justify-between xl:p-16 dark:border-r dark:border-slate-800"
    >
        <div
            class="pointer-events-none absolute top-1/4 -right-32 h-96 w-96 rounded-full bg-brand-600/30 blur-3xl"
        ></div>
        <div class="relative z-10">
            <Link
                href={toUrl(home())}
                class="inline-block {focusRing}"
                aria-label={t('nav.home')}
            >
                <NovaLogo />
            </Link>
        </div>
        <div class="relative z-10 max-w-lg">
            <div class="mb-6 h-1 w-12 rounded-full bg-brand-400"></div>
            <p
                class="text-4xl leading-tight font-bold tracking-tight xl:text-5xl"
            >
                {t('auth.panelTitle')}
            </p>
            <p class="mt-6 max-w-md text-base leading-7 text-slate-300">
                {t('auth.panelText')}
            </p>
        </div>
        <p class="relative z-10 text-xs text-slate-400">
            © {year} {page.props.site.title}. {t('auth.panelFooter')}
        </p>
    </aside>

    <div class="flex flex-col px-6 py-6 sm:px-10">
        <header class="flex items-center justify-between gap-2">
            <Link
                href={toUrl(home())}
                class="lg:invisible {focusRing}"
                aria-label={t('nav.home')}
            >
                <NovaLogo />
            </Link>
            <div class="flex items-center gap-1">
                <LanguageToggle />
                <ThemeToggle />
            </div>
        </header>

        <main class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-md">
                <div class="mb-8">
                    {#if eyebrowKey}
                        <p
                            class="mb-3 text-sm font-semibold text-brand-600 uppercase dark:text-brand-400"
                        >
                            {t(eyebrowKey)}
                        </p>
                    {/if}
                    {#if titleKey}
                        <h1 class="text-3xl font-bold tracking-tight">
                            {t(titleKey)}
                        </h1>
                    {/if}
                    {#if descriptionKey}
                        <p
                            class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400"
                        >
                            {t(descriptionKey)}
                        </p>
                    {/if}
                </div>

                {@render children?.()}
            </div>
        </main>

        <p class="text-center text-xs text-slate-500 lg:hidden">
            © {year} {page.props.site.title}. {t('landing.rights')}
        </p>
    </div>
</div>
