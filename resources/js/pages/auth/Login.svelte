<script module lang="ts">
    export const layout = {
        eyebrowKey: 'auth.eyebrow',
        titleKey: 'auth.loginTitle',
        descriptionKey: 'auth.loginText',
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Checkbox } from '@/components/ui/checkbox';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { t } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { home } from '@/routes';
    import { store } from '@/routes/login';
    import { request } from '@/routes/password';

    let {
        status = '',
        canResetPassword,
    }: {
        status?: string;
        canResetPassword: boolean;
    } = $props();

    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900';
    const link =
        'rounded font-semibold text-brand-600 hover:text-brand-700 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:text-brand-400';
</script>

<AppHead title={t('auth.signIn')} />

{#if status}
    <p
        class="mb-4 text-sm font-medium text-emerald-700 dark:text-emerald-400"
        role="status"
    >
        {status}
    </p>
{/if}

<Form {...store.form()} resetOnSuccess={['password']} class="space-y-5">
    {#snippet children({ errors, processing })}
        <div class="grid gap-2">
            <Label for="email">{t('auth.email')}</Label>
            <Input
                id="email"
                type="email"
                name="email"
                required
                autocomplete="email"
                placeholder="you@example.com"
                class={field}
            />
            <InputError message={errors.email} />
        </div>

        <div class="grid gap-2">
            <div class="flex items-center justify-between">
                <Label for="password">{t('auth.password')}</Label>
                {#if canResetPassword}
                    <Link href={toUrl(request())} class="text-xs {link}">
                        {t('auth.forgot')}
                    </Link>
                {/if}
            </div>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder={t('auth.passwordPlaceholder')}
                class={field}
            />
            <InputError message={errors.password} />
        </div>

        <Label for="remember" class="flex items-center gap-2 font-normal">
            <Checkbox id="remember" name="remember" />
            <span>{t('auth.remember')}</span>
        </Label>

        <Button
            type="submit"
            size="xl"
            class="w-full"
            disabled={processing}
            data-test="login-button"
        >
            {#if processing}<Spinner />{/if}
            {t('auth.signIn')}
            <span aria-hidden="true">→</span>
        </Button>
    {/snippet}
</Form>

<p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
    {t('auth.noAccount')}
    <Link href={toUrl(home())} class={link}>{t('auth.explore')}</Link>
</p>
