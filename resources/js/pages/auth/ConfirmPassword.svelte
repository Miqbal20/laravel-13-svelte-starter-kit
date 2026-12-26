<script module lang="ts">
    export const layout = {
        titleKey: 'auth.confirmTitle',
        descriptionKey: 'auth.confirmText',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { t } from '@/lib/i18n';
    import { store } from '@/routes/password/confirm';

    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900';
</script>

<AppHead title={t('auth.confirmTitle')} />

<Form {...store.form()} resetOnSuccess class="space-y-5">
    {#snippet children({ errors, processing })}
        <div class="grid gap-2">
            <Label for="password">{t('auth.password')}</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
                class={field}
            />
            <InputError message={errors.password} />
        </div>

        <Button
            type="submit"
            size="xl"
            class="w-full"
            disabled={processing}
            data-test="confirm-password-button"
        >
            {#if processing}<Spinner />{/if}
            {t('auth.confirmTitle')}
        </Button>
    {/snippet}
</Form>
