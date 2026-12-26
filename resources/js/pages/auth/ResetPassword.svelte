<script module lang="ts">
    export const layout = {
        titleKey: 'auth.resetTitle',
        descriptionKey: 'auth.resetText',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { t } from '@/lib/i18n';
    import { update } from '@/routes/password';

    let {
        token,
        email,
        passwordRules,
    }: {
        token: string;
        email: string;
        passwordRules: string;
    } = $props();

    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900';
</script>

<AppHead title={t('auth.resetTitle')} />

<Form
    {...update.form()}
    transform={(data) => ({ ...data, token, email })}
    resetOnSuccess={['password', 'password_confirmation']}
    class="space-y-5"
>
    {#snippet children({ errors, processing })}
        <div class="grid gap-2">
            <Label for="email">{t('auth.email')}</Label>
            <Input
                id="email"
                type="email"
                name="email"
                autocomplete="email"
                value={email}
                class={field}
                readonly
            />
            <InputError message={errors.email} />
        </div>

        <div class="grid gap-2">
            <Label for="password">{t('auth.password')}</Label>
            <PasswordInput
                id="password"
                name="password"
                autocomplete="new-password"
                class={field}
                passwordrules={passwordRules}
            />
            <InputError message={errors.password} />
        </div>

        <div class="grid gap-2">
            <Label for="password_confirmation">
                {t('auth.confirmPasswordLabel')}
            </Label>
            <PasswordInput
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                class={field}
                passwordrules={passwordRules}
            />
            <InputError message={errors.password_confirmation} />
        </div>

        <Button
            type="submit"
            size="xl"
            class="w-full"
            disabled={processing}
            data-test="reset-password-button"
        >
            {#if processing}<Spinner />{/if}
            {t('auth.resetTitle')}
        </Button>
    {/snippet}
</Form>
