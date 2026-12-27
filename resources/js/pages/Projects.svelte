<script module lang="ts">
    export const layout = {
        titleKey: 'projects.title',
    };
</script>

<script lang="ts">
    import { router, page } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import ProjectController from '@/actions/App/Http/Controllers/ProjectController';
    import AppHead from '@/components/AppHead.svelte';
    import DataTable from '@/components/nova/DataTable.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import ProgressBar from '@/components/nova/ProgressBar.svelte';
    import ProjectFormModal from '@/components/nova/ProjectFormModal.svelte';
    import StatCard from '@/components/nova/StatCard.svelte';
    import StatusBadge, {
        statusLabels,
    } from '@/components/nova/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { formatDueDate } from '@/lib/format';
    import { untrack } from 'svelte';
    import { currentLocale, t } from '@/lib/i18n';
    import type { Project, ProjectStatus } from '@/types/project';

    let { projects }: { projects: Project[] } = $props();

    let query = $state('');
    let status = $state('all');
    let tablePage = $state(1);
    let highlightId = $state<number | null>(null);

    // Ids already on screen, to tell a new project from an edited one.
    let knownIds = new Set(untrack(() => projects.map((project) => project.id)));

    $effect(() => {
        const added = projects.find((project) => !knownIds.has(project.id));
        knownIds = new Set(projects.map((project) => project.id));

        if (added) {
            // It is the newest, so clearing the filters puts it on page one.
            query = '';
            status = 'all';
            tablePage = 1;
            highlightId = added.id;
        }
    });

    $effect(() => {
        if (highlightId === null) {
            return;
        }

        const timer = setTimeout(() => (highlightId = null), 2500);

        return () => clearTimeout(timer);
    });

    const count = (status: ProjectStatus) =>
        projects.filter((project) => project.status === status).length;

    const statusLabel = (status: string) =>
        t(statusLabels[status as ProjectStatus]);

    // One dialog at a time.
    let dialog = $state<
        | { type: 'create' }
        | { type: 'view' | 'edit' | 'delete'; project: Project }
        | null
    >(null);
    let deleting = $state(false);

    const close = () => (dialog = null);

    const closeWhenDismissed = (open: boolean) => {
        if (!open) {
            close();
        }
    };

    const destroy = (project: Project) =>
        router.delete(ProjectController.destroy(project.id).url, {
            preserveScroll: true,
            onStart: () => (deleting = true),
            onFinish: () => (deleting = false),
            onSuccess: close,
        });

    const details = (project: Project) => [
        { label: t('projects.category'), value: project.category },
        { label: t('table.status'), value: statusLabel(project.status) },
        { label: t('table.progress'), value: `${project.progress}%` },
        {
            label: t('table.due'),
            value: formatDueDate(project.due, currentLocale()),
        },
        { label: t('table.owner'), value: project.owner },
    ];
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
            onclick={() => (dialog = { type: 'create' })}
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
            bind:query
            bind:status
            bind:page={tablePage}
            highlightKey={highlightId}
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
                    <div class="flex gap-1">
                        <Button
                            variant="ghost"
                            size="icon"
                            title={t('projects.view')}
                            aria-label="{t('projects.view')}: {project.name}"
                            onclick={() =>
                                (dialog = { type: 'view', project })}
                        >
                            <Eye class="size-4" />
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon"
                            title={t('projects.edit')}
                            aria-label="{t('projects.edit')}: {project.name}"
                            onclick={() =>
                                (dialog = { type: 'edit', project })}
                        >
                            <Pencil class="size-4" />
                        </Button>
                        <Button
                            variant="ghost"
                            size="icon"
                            class="text-rose-600 hover:text-rose-700 dark:text-rose-400"
                            title={t('projects.delete')}
                            aria-label="{t('projects.delete')}: {project.name}"
                            onclick={() =>
                                (dialog = { type: 'delete', project })}
                        >
                            <Trash2 class="size-4" />
                        </Button>
                    </div>
                {/if}
            {/snippet}
        </DataTable>
    </div>

    <footer class="py-8 text-center text-xs text-slate-500">
        © {new Date().getFullYear()} {page.props.site.title}. {t('landing.rights')}
    </footer>
</div>

{#if dialog?.type === 'create'}
    <ProjectFormModal onClose={close} />
{:else if dialog?.type === 'edit'}
    <ProjectFormModal project={dialog.project} onClose={close} />
{:else if dialog?.type === 'view'}
    <Modal
        bind:open={() => true, closeWhenDismissed}
        title={dialog.project.name}
    >
        <dl class="divide-y divide-slate-100 text-sm dark:divide-slate-800">
            {#each details(dialog.project) as detail (detail.label)}
                <div class="flex justify-between gap-4 py-2">
                    <dt class="text-slate-500">{detail.label}</dt>
                    <dd class="text-right font-medium">{detail.value}</dd>
                </div>
            {/each}
        </dl>
        {#snippet footer()}
            <Button onclick={close}>{t('common.close')}</Button>
        {/snippet}
    </Modal>
{:else if dialog?.type === 'delete'}
    {@const project = dialog.project}
    <Modal
        bind:open={() => true, closeWhenDismissed}
        title={t('projects.delete')}
        description={t('projects.deleteText', { name: project.name })}
    >
        {#snippet footer()}
            <Button variant="outline" onclick={close}>
                {t('settings.cancel')}
            </Button>
            <Button
                variant="destructive"
                disabled={deleting}
                onclick={() => destroy(project)}
            >
                {t('projects.delete')}
            </Button>
        {/snippet}
    </Modal>
{/if}
