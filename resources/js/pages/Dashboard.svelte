<script module lang="ts">
    export const layout = {
        titleKey: 'common.dashboard',
    };
</script>

<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import CircleDot from '@lucide/svelte/icons/circle-dot';
    import Clock from '@lucide/svelte/icons/clock';
    import Folder from '@lucide/svelte/icons/folder';
    import Users from '@lucide/svelte/icons/users';
    import { onMount } from 'svelte';
    import AppHead from '@/components/AppHead.svelte';
    import ActivityChart from '@/components/nova/ActivityChart.svelte';
    import DataTable from '@/components/nova/DataTable.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import ProgressBar from '@/components/nova/ProgressBar.svelte';
    import StatCard from '@/components/nova/StatCard.svelte';
    import StatusBadge from '@/components/nova/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDate, formatDueDate, greetingKey } from '@/lib/format';
    import { currentLocale, t } from '@/lib/i18n';
    import {
        activities,
        metrics,
        weeklyActivity,
    } from '@/lib/sample-data';
    import type { Project } from '@/types/project';
    import { initials } from '@/lib/format';
    import { toUrl } from '@/lib/utils';
    import { projects as projectsPage } from '@/routes';

    const icons = {
        projects: {
            component: Folder,
            tone: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
        },
        tasks: {
            component: Clock,
            tone: 'bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-400',
        },
        members: {
            component: Users,
            tone: 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-400',
        },
        rate: {
            component: CircleDot,
            tone: 'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400',
        },
    };

    let {
        totalProjects,
        activeProjects,
    }: { totalProjects: number; activeProjects: Project[] } = $props();

    const firstName = $derived(page.props.auth.user.name.split(' ')[0]);
    let newProjectOpen = $state(false);

    // Set in the browser so the date and greeting use the visitor's clock.
    let now = $state<Date | null>(null);
    onMount(() => {
        now = new Date();
    });

    const moreLink =
        'rounded text-xs font-semibold text-brand-600 hover:text-brand-700 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:text-brand-400';
    const panel =
        'rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6 dark:border-slate-800 dark:bg-slate-900';
</script>

<AppHead title={t('common.dashboard')} />

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="min-h-5 text-sm text-slate-500">
                {#if now}
                    {formatDate(now, currentLocale(), {
                        weekday: 'long',
                        month: 'long',
                        day: 'numeric',
                        year: 'numeric',
                    })}
                {/if}
            </p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">
                {now ? t(greetingKey(now.getHours())) : t('greeting.hello')},
                {firstName} <span aria-hidden="true">✦</span>
            </h1>
            <p class="mt-2 text-sm text-slate-500">{t('dashboard.intro')}</p>
        </div>
        <Button size="xl" class="h-11" onclick={() => (newProjectOpen = true)}>
            <span aria-hidden="true">+</span>
            {t('dashboard.newProject')}
        </Button>
    </div>

    <section
        class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
        aria-label={t('dashboard.metrics')}
    >
        {#each metrics as metric (metric.label)}
            {@const Icon = icons[metric.icon].component}
            <StatCard
                label={t(metric.label)}
                value={metric.icon === 'projects'
                    ? totalProjects
                    : metric.value}
                trend={metric.icon === 'projects' ? undefined : metric.trend}
                hint={metric.icon === 'projects'
                    ? t('projects.totalHint')
                    : t(metric.hint)}
                tone={icons[metric.icon].tone}
            >
                {#snippet icon()}
                    <Icon class="size-4" />
                {/snippet}
            </StatCard>
        {/each}
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-[1.65fr_1fr]">
        <section class={panel}>
            <h2 class="font-semibold">{t('dashboard.activityTitle')}</h2>
            <p class="mt-1 text-xs text-slate-500">
                {t('dashboard.activityText')}
            </p>
            <ActivityChart values={weeklyActivity} />
        </section>

        <section class={panel}>
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold">{t('dashboard.recentTitle')}</h2>
                <Link href={toUrl(projectsPage())} class={moreLink}>
                    {t('dashboard.viewAll')}
                </Link>
            </div>
            <p class="mt-1 text-xs text-slate-500">
                {t('dashboard.recentText')}
            </p>
            <ul class="mt-6 space-y-5">
                {#each activities as activity (activity.id)}
                    <li class="flex gap-3">
                        <span
                            class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-sm {activity.tone}"
                            aria-hidden="true"
                        >
                            {activity.icon}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm">
                                <span class="font-semibold">
                                    {activity.person}
                                </span>
                                {t(activity.action)}
                            </p>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                {activity.subject}
                            </p>
                            <p class="mt-1 text-[11px] text-slate-500">
                                {t(activity.ago)}
                            </p>
                        </div>
                    </li>
                {/each}
            </ul>
        </section>
    </div>

    <div class="mt-6">
        <DataTable
            title={t('dashboard.projectsTitle')}
            description={t('dashboard.projectsText')}
            rows={activeProjects}
            rowKey={(project) => project.id}
            paginated={false}
            columns={[
                { key: 'name', label: t('table.project') },
                { key: 'status', label: t('table.status') },
                { key: 'progress', label: t('table.progress') },
                { key: 'due', label: t('table.due') },
                { key: 'owner', label: t('table.owner') },
            ]}
        >
            {#snippet actions()}
                <Link href={toUrl(projectsPage())} class={moreLink}>
                    {t('dashboard.seeAll')} <span aria-hidden="true">→</span>
                </Link>
            {/snippet}
            {#snippet cell(project, key)}
                {#if key === 'name'}
                    <p class="font-semibold">{project.name}</p>
                    <p class="mt-1 text-xs text-slate-500">
                        {project.category}
                    </p>
                {:else if key === 'status'}
                    <StatusBadge status={project.status} />
                {:else if key === 'progress'}
                    <ProgressBar value={project.progress} label={project.name} />
                {:else if key === 'due'}
                    <span class="text-xs text-slate-500">
                        {formatDueDate(project.due, currentLocale())}
                    </span>
                {:else}
                    <span
                        class="grid h-7 w-7 place-items-center rounded-full bg-brand-100 text-[9px] font-bold text-brand-700 dark:bg-brand-900 dark:text-brand-200"
                        title={project.owner}
                    >
                        {initials(project.owner)}
                    </span>
                {/if}
            {/snippet}
        </DataTable>
    </div>

    <footer class="py-8 text-center text-xs text-slate-500">
        © {new Date().getFullYear()} {page.props.site.title}. {t('landing.rights')}
    </footer>
</div>

<Modal
    bind:open={newProjectOpen}
    title={t('dashboard.newProject')}
    description={t('common.notBuilt')}
>
    {#snippet footer()}
        <Button onclick={() => (newProjectOpen = false)}>
            {t('common.close')}
        </Button>
    {/snippet}
</Modal>
