<script module lang="ts">
    export const layout = {
        titleKey: 'auth.confirmTitle',
    };
</script>

<script lang="ts">
    import { Form, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Label } from '@/components/ui/label';
    import { t } from '@/lib/i18n';
    import { dashboard } from '@/routes';
    import { store } from '@/routes/password/confirm';

    const leave = () => router.visit(dashboard().url);
</script>

<AppHead title={t('auth.confirmTitle')} />

<Modal
    bind:open={
        () => true,
        (open) => {
            if (!open) {
                leave();
            }
        }
    }
    title={t('auth.confirmTitle')}
    description={t('auth.confirmText')}
>
    <Form {...store.form()} resetOnSuccess class="space-y-4">
        {#snippet children({ errors, processing })}
            <div class="grid gap-2">
                <Label for="password">{t('auth.password')}</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />
                <InputError message={errors.password} />
            </div>
            <div class="flex justify-end gap-3">
                <Button type="button" variant="outline" onclick={leave}>
                    {t('settings.cancel')}
                </Button>
                <Button
                    type="submit"
                    disabled={processing}
                    data-test="confirm-password-button"
                >
                    {t('auth.confirmTitle')}
                </Button>
            </div>
        {/snippet}
    </Form>
</Modal>
