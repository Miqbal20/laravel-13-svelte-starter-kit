<script module lang="ts">
    export const layout = {
        titleKey: 'sidebar.settings',
    };
</script>

<script lang="ts">
    import { useForm } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import FormSection from '@/components/nova/FormSection.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { t } from '@/lib/i18n';
    import { update } from '@/routes/general';

    let {
        settings,
    }: {
        settings: {
            title: string;
            metaDescription: string;
            metaKeywords: string;
            logoUrl: string | null;
        };
    } = $props();

    const initial = untrack(() => settings);
    const form = useForm({
        title: initial.title,
        meta_description: initial.metaDescription,
        meta_keywords: initial.metaKeywords,
        logo: null as File | null,
        remove_logo: false,
    });

    let fileInput = $state<HTMLInputElement | null>(null);

    const clearFile = () => {
        form.logo = null;
        form.remove_logo = false;

        if (fileInput) {
            fileInput.value = '';
        }
    };

    const submit = (event: SubmitEvent) => {
        event.preventDefault();

        form.post(update().url, {
            preserveScroll: true,
            forceFormData: true,
            onSuccess: clearFile,
        });
    };

    const field =
        'w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus-visible:border-brand-500 focus-visible:ring-4 focus-visible:ring-brand-100 focus-visible:outline-hidden dark:border-slate-800 dark:bg-slate-950';
</script>

<AppHead title={t('settings.general')} />

<form onsubmit={submit}>
    <FormSection
        title={t('settings.generalTitle')}
        description={t('settings.generalText')}
    >
        <div class="grid gap-2">
            <Label for="site-title">{t('settings.siteTitle')}</Label>
            <Input
                id="site-title"
                required
                maxlength={60}
                class="h-12 rounded-xl px-4"
                bind:value={form.title}
            />
            <InputError message={form.errors.title} />
        </div>

        <div class="grid gap-2">
            <Label for="meta-description">{t('settings.metaDescription')}</Label>
            <textarea
                id="meta-description"
                rows="3"
                maxlength="255"
                class={field}
                bind:value={form.meta_description}
            ></textarea>
            <InputError message={form.errors.meta_description} />
        </div>

        <div class="grid gap-2">
            <Label for="meta-keywords">{t('settings.metaKeywords')}</Label>
            <Input
                id="meta-keywords"
                maxlength={255}
                class="h-12 rounded-xl px-4"
                placeholder="starter, dashboard, laravel"
                bind:value={form.meta_keywords}
            />
            <InputError message={form.errors.meta_keywords} />
        </div>

        <div class="grid gap-2">
            <Label for="logo">{t('settings.logo')}</Label>
            {#if settings.logoUrl && !form.remove_logo}
                <div class="flex items-center gap-4">
                    <img
                        src={settings.logoUrl}
                        alt={t('settings.logo')}
                        class="h-14 w-14 rounded-xl border border-slate-200 object-contain dark:border-slate-800"
                    />
                    <Button
                        type="button"
                        variant="outline"
                        size="sm"
                        onclick={() => (form.remove_logo = true)}
                    >
                        {t('settings.removeLogo')}
                    </Button>
                </div>
            {/if}
            <input
                id="logo"
                type="file"
                accept="image/png,image/jpeg,image/webp"
                class={field}
                bind:this={fileInput}
                onchange={(event) =>
                    (form.logo = event.currentTarget.files?.[0] ?? null)}
            />
            <p class="text-xs text-muted-foreground">
                {t('settings.logoHint')}
            </p>
            <InputError message={form.errors.logo} />
        </div>

        {#snippet footer()}
            <Button type="submit" disabled={form.processing}>
                {t('settings.save')}
            </Button>
        {/snippet}
    </FormSection>
</form>
