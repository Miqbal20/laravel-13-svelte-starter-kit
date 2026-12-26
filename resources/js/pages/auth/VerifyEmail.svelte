<script module lang="ts">
    export const layout = {
        titleKey: 'auth.verifyTitle',
        descriptionKey: 'auth.verifyText',
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import { Button } from '@/components/ui/button';
    import { Spinner } from '@/components/ui/spinner';
    import { t } from '@/lib/i18n';
    import { toUrl } from '@/lib/utils';
    import { logout } from '@/routes';
    import { send } from '@/routes/verification';

    let { status = '' }: { status?: string } = $props();

    const link =
        'rounded font-semibold text-brand-600 hover:text-brand-700 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:text-brand-400';
</script>

<AppHead title={t('auth.verifyTitle')} />

{#if status === 'verification-link-sent'}
    <p
        class="mb-4 text-sm font-medium text-emerald-700 dark:text-emerald-400"
        role="status"
    >
        {t('auth.verifySent')}
    </p>
{/if}

<Form {...send.form()} class="space-y-6 text-center">
    {#snippet children({ processing })}
        <Button type="submit" size="xl" class="w-full" disabled={processing}>
            {#if processing}<Spinner />{/if}
            {t('auth.resend')}
        </Button>

        <Link href={toUrl(logout())} as="button" class="text-sm {link}">
            {t('auth.logout')}
        </Link>
    {/snippet}
</Form>
