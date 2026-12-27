<script lang="ts">
    import { useHttp } from '@inertiajs/svelte';
    import InputError from '@/components/InputError.svelte';
    import Modal from '@/components/nova/Modal.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Label } from '@/components/ui/label';
    import { passwordPrompt } from '@/lib/confirm-password.svelte';
    import { t } from '@/lib/i18n';
    import { store } from '@/routes/password/confirm';

    const form = useHttp({ password: '' });

    const close = () => {
        passwordPrompt.action = null;
        form.reset();
        form.clearErrors();
    };

    const submit = (event: SubmitEvent) => {
        event.preventDefault();

        form.post(store().url, {
            onSuccess: () => {
                const action = passwordPrompt.action;
                close();
                action?.();
            },
        });
    };
</script>

<Modal
    bind:open={
        () => passwordPrompt.action !== null,
        (open) => {
            if (!open) {
                close();
            }
        }
    }
    title={t('auth.confirmTitle')}
    description={t('auth.confirmText')}
>
    <form onsubmit={submit} class="space-y-4">
        <div class="grid gap-2">
            <Label for="confirm-password">{t('auth.password')}</Label>
            <PasswordInput
                id="confirm-password"
                name="password"
                required
                autocomplete="current-password"
                bind:value={form.password}
            />
            <InputError message={form.errors.password} />
        </div>
        <div class="flex justify-end gap-3">
            <Button type="button" variant="outline" onclick={close}>
                {t('settings.cancel')}
            </Button>
            <Button type="submit" disabled={form.processing}>
                {t('auth.confirmTitle')}
            </Button>
        </div>
    </form>
</Modal>
