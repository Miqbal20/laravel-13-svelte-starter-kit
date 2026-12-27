<script module lang="ts">
    export const layout = {
        titleKey: 'sidebar.settings',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import SecurityController from '@/actions/App/Http/Controllers/Settings/SecurityController';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import FormSection from '@/components/nova/FormSection.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Label } from '@/components/ui/label';
    import { t } from '@/lib/i18n';

    let { passwordRules }: { passwordRules: string } = $props();
    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-950';
</script>

<AppHead title={t('settings.security')} />

<Form
    {...SecurityController.update.form()}
    options={{ preserveScroll: true }}
    resetOnSuccess
    resetOnError={['password', 'password_confirmation', 'current_password']}
>
    {#snippet children({ errors, processing })}
        <FormSection
            title={t('settings.passwordTitle')}
            description={t('settings.passwordText')}
        >
            <div class="grid gap-2">
                <Label for="current_password">{t('settings.currentPassword')}</Label>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    class={field}
                    autocomplete="current-password"
                />
                <InputError message={errors.current_password} />
            </div>

            <div class="grid gap-2">
                <Label for="password">{t('settings.newPassword')}</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    class={field}
                    autocomplete="new-password"
                    passwordrules={passwordRules}
                />
                <InputError message={errors.password} />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">{t('auth.confirmPasswordLabel')}</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    class={field}
                    autocomplete="new-password"
                    passwordrules={passwordRules}
                />
                <InputError message={errors.password_confirmation} />
            </div>

            {#snippet footer()}
                <Button
                    type="submit"
                    disabled={processing}
                    data-test="update-password-button"
                >
                    {t('settings.save')}
                </Button>
            {/snippet}
        </FormSection>
    {/snippet}
</Form>
