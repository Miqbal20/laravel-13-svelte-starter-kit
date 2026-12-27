<script lang="ts">
    import { useForm } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import ProjectController from '@/actions/App/Http/Controllers/ProjectController';
    import InputError from '@/components/InputError.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import { statusLabels } from '@/components/nova/StatusBadge.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { t } from '@/lib/i18n';
    import type { Project, ProjectStatus } from '@/types/project';

    /** Pass a project to edit it, or nothing to create one. */
    let { project, onClose }: { project?: Project; onClose: () => void } =
        $props();

    // The parent mounts a new dialog each time, so read the project once.
    const initial = untrack(() => project);

    const form = useForm({
        name: initial?.name ?? '',
        category: initial?.category ?? '',
        status: initial?.status ?? ('Planning' as ProjectStatus),
        // `progress` is taken by useForm, so it is renamed on the way out.
        percent: initial?.progress ?? 0,
        due_date: initial?.due ?? '',
        owner: initial?.owner ?? '',
    });

    form.transform(({ percent, ...data }) => ({ ...data, progress: percent }));

    const submit = (event: SubmitEvent) => {
        event.preventDefault();

        const options = { preserveScroll: true, onSuccess: () => onClose() };

        if (initial) {
            form.put(ProjectController.update(initial.id).url, options);
        } else {
            form.post(ProjectController.store().url, options);
        }
    };
</script>

<Modal
    bind:open={
        () => true,
        (open) => {
            if (!open) {
                onClose();
            }
        }
    }
    title={initial ? t('projects.edit') : t('dashboard.newProject')}
>
    <form onsubmit={submit} class="grid gap-4 sm:grid-cols-2">
        <div class="grid gap-2 sm:col-span-2">
            <Label for="project-name">{t('table.project')}</Label>
            <Input
                id="project-name"
                required
                maxlength={100}
                bind:value={form.name}
            />
            <InputError message={form.errors.name} />
        </div>
        <div class="grid gap-2">
            <Label for="project-category">{t('projects.category')}</Label>
            <Input
                id="project-category"
                required
                maxlength={100}
                bind:value={form.category}
            />
            <InputError message={form.errors.category} />
        </div>
        <div class="grid gap-2">
            <Label for="project-owner">{t('table.owner')}</Label>
            <Input
                id="project-owner"
                required
                maxlength={100}
                bind:value={form.owner}
            />
            <InputError message={form.errors.owner} />
        </div>
        <div class="grid gap-2">
            <Label for="project-status">{t('table.status')}</Label>
            <select
                id="project-status"
                class="h-9 rounded-md border border-input bg-background px-3 text-sm focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                bind:value={form.status}
            >
                {#each Object.entries(statusLabels) as [value, labelKey] (value)}
                    <option {value}>{t(labelKey)}</option>
                {/each}
            </select>
            <InputError message={form.errors.status} />
        </div>
        <div class="grid gap-2">
            <Label for="project-progress">{t('table.progress')} (%)</Label>
            <Input
                id="project-progress"
                type="number"
                min={0}
                max={100}
                required
                bind:value={form.percent}
            />
            <InputError message={(form.errors as Record<string, string>).progress} />
        </div>
        <div class="grid gap-2 sm:col-span-2">
            <Label for="project-due">{t('table.due')}</Label>
            <Input
                id="project-due"
                type="date"
                required
                bind:value={form.due_date}
            />
            <InputError message={form.errors.due_date} />
        </div>
        <div class="flex justify-end gap-3 sm:col-span-2">
            <Button type="button" variant="outline" onclick={onClose}>
                {t('settings.cancel')}
            </Button>
            <Button type="submit" disabled={form.processing}>
                {t('settings.save')}
            </Button>
        </div>
    </form>
</Modal>
