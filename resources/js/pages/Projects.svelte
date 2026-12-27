<script module lang="ts">
    export const layout = {
        titleKey: 'projects.title',
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import DataTable from '@/components/nova/DataTable.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import ProgressBar from '@/components/nova/ProgressBar.svelte';
    import StatCard from '@/components/nova/StatCard.svelte';
    import StatusBadge, {
        statusLabels,
    } from '@/components/nova/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDueDate } from '@/lib/format';
    import { currentLocale, t } from '@/lib/i18n';
    import { projects } from '@/lib/sample-data';
    import type { Project, ProjectStatus } from '@/lib/sample-data';

    const count = (status: ProjectStatus) =>
        projects.filter((project) => project.status === status).length;

    const statusLabel = (status: string) =>
        t(statusLabels[status as ProjectStatus]);

    // Title of the dialog that says a feature is not built; empty when closed.
    let notice = $state('');
    let noticeOpen = $state(false);

    const showNotice = (title: string) => {
        notice = title;
        noticeOpen = true;
    };
</script>

<AppHead title={t('projects.title')} />

<div class="mx-auto max-w-7xl px-4 py-8 sm:px-8">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                {t('projects.title')}
            </h1>
            <p class="mt-2 text-sm text-slate-500">{t('projects.intro')}</p>
        </div>
        <Button
            size="xl"
            class="h-11"
            onclick={() => showNotice(t('dashboard.newProject'))}
        >
            <span aria-hidden="true">+</span>
            {t('dashboard.newProject')}
        </Button>
    </div>

    <section
        class="mt-8 grid gap-4 sm:grid-cols-3"
        aria-label={t('projects.summary')}
    >
        <StatCard
            label={t('metric.projects')}
            value={projects.length}
            hint={t('projects.totalHint')}
        />
        <StatCard
            label={t('status.inProgress')}
            value={count('In progress')}
            hint={t('projects.inProgressHint')}
        />
        <StatCard
            label={t('status.completed')}
            value={count('Completed')}
            hint={t('projects.completedHint')}
        />
    </section>

    <div class="mt-6">
        <DataTable
            title={t('projects.allTitle')}
            description={t('projects.allText')}
            rows={projects}
            rowKey={(project: Project) => project.id}
            searchText={(project: Project) =>
                `${project.name} ${project.category} ${project.owner}`}
            searchPlaceholder={t('projects.search')}
            filter={{
                label: t('projects.allStatuses'),
                options: Object.keys(statusLabels),
                optionLabel: statusLabel,
                value: (project: Project) => project.status,
            }}
            columns={[
                { key: 'name', label: t('table.project') },
                { key: 'status', label: t('table.status') },
                { key: 'progress', label: t('table.progress') },
                { key: 'due', label: t('table.due') },
                { key: 'owner', label: t('table.owner') },
                { key: 'actions', label: t('table.actions') },
            ]}
        >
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
                {:else if key === 'owner'}
                    <span class="text-xs">{project.owner}</span>
                {:else}
                    <Button
                        variant="link"
                        size="sm"
                        class="px-0 text-xs font-semibold"
                        aria-label="{t('projects.view')}: {project.name}"
                        onclick={() => showNotice(project.name)}
                    >
                        {t('projects.view')}
                    </Button>
                {/if}
            {/snippet}
        </DataTable>
    </div>

    <footer class="py-8 text-center text-xs text-slate-500">
        © {new Date().getFullYear()} Nova. {t('landing.rights')}
    </footer>
</div>

<Modal bind:open={noticeOpen} title={notice} description={t('common.notBuilt')}>
    {#snippet footer()}
        <Button onclick={() => (noticeOpen = false)}>{t('common.close')}</Button>
    {/snippet}
</Modal>
