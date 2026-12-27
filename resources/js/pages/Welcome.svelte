<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import { Button } from '@/components/ui/button';
    import LanguageToggle from '@/components/nova/LanguageToggle.svelte';
    import NovaLogo from '@/components/nova/NovaLogo.svelte';
    import ProductPreview from '@/components/nova/ProductPreview.svelte';
    import ThemeToggle from '@/components/nova/ThemeToggle.svelte';
    import { t } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { dashboard, home, login } from '@/routes';

    const auth = $derived(page.props.auth);
    // Signed-in users skip the login page and go straight to the dashboard.
    const appHref = $derived(toUrl(auth.user ? dashboard() : login()));
    const year = new Date().getFullYear();

    const focusRing =
        'focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden';

    const sections = $derived([
        { href: '#features', label: t('nav.features') },
        { href: '#about', label: t('nav.about') },
        { href: '#contact', label: t('nav.contact') },
    ]);

    const avatars = [
        { initials: 'JD', tone: 'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' },
        { initials: 'AK', tone: 'bg-sky-100 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300' },
        { initials: 'ML', tone: 'bg-rose-100 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' },
    ];

    const features = $derived([
        {
            title: t('landing.overviewTitle'),
            text: t('landing.overviewText'),
            tone: 'bg-brand-50 dark:bg-brand-500/15 text-brand-600 dark:text-brand-400',
            icon: 'M4 5h16v14H4zM8 9h8M8 13h5',
        },
        {
            title: t('landing.workflowsTitle'),
            text: t('landing.workflowsText'),
            tone: 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400',
            icon: 'M8 12h8M12 8v8M4 5h16v14H4z',
        },
        {
            title: t('landing.focusTitle'),
            text: t('landing.focusText'),
            tone: 'bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400',
            icon: 'M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
        },
    ]);
</script>

<AppHead title={t('landing.title')}>
    <meta name="description" content={t('landing.description')} />
</AppHead>

<div data-landing class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100">
    <header
        class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8"
    >
        <Link
            href={toUrl(home())}
            class="rounded-xl {focusRing}"
            aria-label={t('nav.home')}
        >
            <NovaLogo />
        </Link>

        <nav
            class="hidden items-center gap-8 text-sm font-medium text-slate-600 dark:text-slate-400 md:flex"
            aria-label={t('nav.main')}
        >
            {#each sections as section (section.href)}
                <a
                    href={section.href}
                    class="rounded transition hover:text-slate-950 dark:hover:text-white {focusRing}"
                >
                    {section.label}
                </a>
            {/each}
        </nav>

        <div class="flex items-center gap-1 sm:gap-3">
            <LanguageToggle />
            <ThemeToggle />
            {#if auth.user}
                <Button asChild size="lg" class="px-3 font-semibold sm:px-4">
                    {#snippet children(props)}
                        <Link {...props} href={appHref}>
                            {t('common.dashboard')}
                        </Link>
                    {/snippet}
                </Button>
            {:else}
                <Button asChild variant="ghost" size="lg" class="hidden px-4 font-semibold text-slate-700 dark:text-slate-300 hover:bg-white dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white sm:inline-flex">
                    {#snippet children(props)}
                        <Link {...props} href={appHref}>
                            {t('common.login')}
                        </Link>
                    {/snippet}
                </Button>
                <Button asChild size="lg" class="px-3 font-semibold sm:px-4">
                    {#snippet children(props)}
                        <Link {...props} href={appHref}>
                            {t('landing.getStarted')}
                            <span class="hidden sm:inline" aria-hidden="true">→</span>
                        </Link>
                    {/snippet}
                </Button>
            {/if}
        </div>
    </header>

    <main>
        <section class="relative overflow-hidden">
            <div
                class="pointer-events-none absolute -top-24 -right-32 h-96 w-96 rounded-full bg-brand-100/70 dark:bg-brand-600/20 blur-3xl"
            ></div>
            <div
                class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-14 px-6 pt-16 pb-24 lg:grid-cols-2 lg:px-8 lg:pt-24 lg:pb-32"
            >
                <div class="relative z-10 max-w-2xl">
                    <div
                        class="mb-7 inline-flex items-center gap-2 rounded-full border border-brand-100 dark:border-brand-500/30 bg-white/80 dark:bg-slate-900/80 px-3.5 py-2 text-xs font-semibold text-brand-700 dark:text-brand-300 shadow-xs"
                    >
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        {t('landing.badge')}
                    </div>
                    <h1
                        class="text-5xl leading-[1.08] font-bold tracking-tight text-slate-950 dark:text-slate-50 sm:text-6xl lg:text-7xl"
                    >
                        {t('landing.headline')}
                        <span class="text-brand-600 dark:text-brand-400">{t('landing.headlineAccent')}</span>
                    </h1>
                    <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600 dark:text-slate-400">
                        {t('landing.intro')}
                    </p>
                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <Button asChild size="xl" class="shadow-lg shadow-brand-600/20 hover:-translate-y-0.5 hover:bg-brand-700">
                            {#snippet children(props)}
                                <Link {...props} href={appHref}>
                                    {t('landing.startBuilding')}
                            <span aria-hidden="true">→</span>
                                </Link>
                            {/snippet}
                        </Button>
                    </div>
                    <div
                        class="mt-10 flex items-center gap-4 text-sm text-slate-500 dark:text-slate-400"
                    >
                        <div class="flex -space-x-2" aria-hidden="true">
                            {#each avatars as avatar (avatar.initials)}
                                <span
                                    class="grid h-8 w-8 place-items-center rounded-full border-2 border-slate-50 dark:border-slate-950 text-xs font-bold {avatar.tone}"
                                >
                                    {avatar.initials}
                                </span>
                            {/each}
                        </div>
                        <p>
                            <span class="font-semibold text-slate-800 dark:text-slate-200">
                                {t('landing.calmTitle')}
                            </span><br />
                            {t('landing.calmText')}
                        </p>
                    </div>
                </div>

                <ProductPreview />
            </div>
        </section>

        <section
            id="features"
            class="border-y border-slate-200/70 dark:border-slate-800 bg-white dark:bg-slate-900 py-20"
        >
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p
                        class="text-sm font-semibold tracking-widest text-brand-600 dark:text-brand-400 uppercase"
                    >
                        {t('landing.featuresEyebrow')}
                    </p>
                    <h2
                        class="mt-4 text-3xl font-bold tracking-tight text-slate-950 dark:text-slate-50 sm:text-4xl"
                    >
                        {t('landing.featuresTitle')}
                    </h2>
                    <p class="mt-4 leading-7 text-slate-600 dark:text-slate-400">
                        {t('landing.featuresText')}
                    </p>
                </div>
                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    {#each features as feature (feature.icon)}
                        <article
                            class="rounded-2xl border border-slate-200 dark:border-slate-800 p-6 transition hover:-translate-y-1 hover:shadow-soft"
                        >
                            <span
                                class="grid h-11 w-11 place-items-center rounded-xl {feature.tone}"
                            >
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d={feature.icon} />
                                </svg>
                            </span>
                            <h3 class="mt-5 font-semibold">{feature.title}</h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                                {feature.text}
                            </p>
                        </article>
                    {/each}
                </div>
            </div>
        </section>

        <section id="about" class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
            <div
                class="flex flex-col items-start justify-between gap-8 rounded-3xl bg-slate-900 px-8 py-10 text-white sm:px-12 sm:py-14 md:flex-row md:items-center"
            >
                <div class="max-w-xl">
                    <p
                        class="text-sm font-semibold tracking-widest text-brand-300 uppercase"
                    >
                        {t('landing.ctaEyebrow')}
                    </p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight">
                        {t('landing.ctaTitle')}
                    </h2>
                    <p class="mt-3 leading-7 text-slate-300">
                        {t('landing.ctaText')}
                    </p>
                </div>
                <Button asChild variant="white" size="xl" class="shrink-0 px-5">
                    {#snippet children(props)}
                        <Link {...props} href={appHref}>
                            {t('landing.createWorkspace')}
                    <span aria-hidden="true">→</span>
                        </Link>
                    {/snippet}
                </Button>
            </div>
        </section>
    </main>

    <footer id="contact" class="border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-7 text-sm text-slate-500 dark:text-slate-400 sm:flex-row sm:items-center sm:justify-between lg:px-8"
        >
            <span>© {year} {page.props.site.title}. {t('landing.rights')}</span>
            <div class="flex gap-5">
                <a
                    href="#features"
                    class="rounded hover:text-slate-900 dark:hover:text-white {focusRing}"
                >
                    {t('nav.features')}
                </a>
                <Link
                    href={appHref}
                    class="rounded hover:text-slate-900 dark:hover:text-white {focusRing}"
                >
                    {auth.user ? t('common.dashboard') : t('common.login')}
                </Link>
            </div>
        </div>
    </footer>
</div>
