<script module lang="ts">
    export const layout = {
        titleKey: 'auth.forgotTitle',
        descriptionKey: 'auth.forgotText',
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { t } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { login } from '@/routes';
    import { email } from '@/routes/password';

    let { status = '' }: { status?: string } = $props();

    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-900';
    const link =
        'rounded font-semibold text-brand-600 hover:text-brand-700 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:text-brand-400';
</script>

<AppHead title={t('auth.forgotTitle')} />

{#if status}
    <p
        class="mb-4 text-sm font-medium text-emerald-700 dark:text-emerald-400"
        role="status"
    >
        {status}
    </p>
{/if}

<Form {...email.form()} class="space-y-5">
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

        <Button
            type="submit"
            size="xl"
            class="w-full"
            disabled={processing}
            data-test="email-password-reset-link-button"
        >
            {#if processing}<Spinner />{/if}
            {t('auth.sendLink')}
        </Button>
    {/snippet}
</Form>

<p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
    {t('auth.returnTo')}
    <Link href={toUrl(login())} class={link}>{t('common.login')}</Link>
</p>
