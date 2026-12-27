<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import Folder from '@lucide/svelte/icons/folder';
    import LayoutGrid from '@lucide/svelte/icons/layout-grid';
    import Settings from '@lucide/svelte/icons/settings';
    import NovaLogo from '@/components/nova/NovaLogo.svelte';
    import { t } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { dashboard, projects } from '@/routes';
    import { edit } from '@/routes/general';

    let {
        collapsed = false,
        onNavigate,
    }: { collapsed?: boolean; onNavigate?: () => void } = $props();

    // Collapsed, the labels are only read out and shown as tooltips.
    const label = $derived(collapsed ? 'sr-only' : '');

    const item =
        'flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden';
    const idle =
        'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-950 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white';
    const current =
        'bg-brand-50 font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300';
    const heading =
        'px-3 text-[11px] font-bold tracking-widest text-slate-500 uppercase';

    const onDashboard = $derived(page.url.startsWith('/dashboard'));
    const onProjects = $derived(page.url.startsWith('/projects'));
    const onSettings = $derived(page.url.startsWith('/settings'));
</script>

<div
    class="flex h-20 shrink-0 items-center border-b border-slate-100 dark:border-slate-800 {collapsed
        ? 'justify-center'
        : 'px-6'}"
>
    <NovaLogo compact={collapsed} />
</div>

<div class="px-4 pt-7">
    <p class="{heading} {label}">{t('sidebar.workspace')}</p>
    <nav class="mt-3 space-y-1" aria-label={t('nav.main')}>
        <Link
            href={toUrl(dashboard())}
            class="{item} {onDashboard ? current : idle} {collapsed
                ? 'justify-center'
                : ''}"
            title={collapsed ? t('common.dashboard') : undefined}
            aria-current={onDashboard ? 'page' : undefined}
            onclick={onNavigate}
        >
            <LayoutGrid class="size-4 shrink-0" aria-hidden="true" />
            <span class={label}>{t('common.dashboard')}</span>
        </Link>
        <Link
            href={toUrl(projects())}
            class="{item} {onProjects ? current : idle} {collapsed
                ? 'justify-center'
                : ''}"
            title={collapsed ? t('projects.title') : undefined}
            aria-current={onProjects ? 'page' : undefined}
            onclick={onNavigate}
        >
            <Folder class="size-4 shrink-0" aria-hidden="true" />
            <span class={label}>{t('projects.title')}</span>
        </Link>
    </nav>
</div>

<div class="mt-8 px-4">
    <p class="{heading} {label}">{t('sidebar.preferences')}</p>
    <nav class="mt-3 space-y-1" aria-label={t('sidebar.preferences')}>
        <Link
            href={toUrl(edit())}
            class="{item} {onSettings ? current : idle} {collapsed
                ? 'justify-center'
                : ''}"
            title={collapsed ? t('sidebar.settings') : undefined}
            aria-current={onSettings ? 'page' : undefined}
            onclick={onNavigate}
        >
            <Settings class="size-4 shrink-0" aria-hidden="true" />
            <span class={label}>{t('sidebar.settings')}</span>
        </Link>
    </nav>
</div>

{#if !collapsed}
    <div class="mt-auto p-4">
        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
            <p class="text-xs font-semibold">{t('sidebar.helpTitle')}</p>
            <p class="mt-2 text-xs leading-5 text-slate-500 dark:text-slate-400">
                {t('sidebar.helpText')}
            </p>
        </div>
    </div>
{/if}
