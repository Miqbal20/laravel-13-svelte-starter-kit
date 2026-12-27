<script module lang="ts">
    export const layout = {
        titleKey: 'sidebar.settings',
    };
</script>

<script lang="ts">
    import { Link, router, useForm } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import FormSection from '@/components/nova/FormSection.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { withConfirmedPassword } from '@/lib/confirm-password.svelte';
    import { deviceName, formatDate } from '@/lib/format';
    import { currentLocale, t } from '@/lib/i18n';
    import type { MessageKey } from '@/lib/i18n';
    import { destroy, store } from '@/routes/blocked-ips';

    type Log = {
        id: number;
        event: keyof typeof events;
        ipAddress: string | null;
        userAgent: string | null;
        createdAt: string;
    };

    let {
        logs,
        blockedIps,
        currentIp,
    }: {
        blockedIps: { id: number; ip_address: string }[];
        currentIp: string;
        logs: {
            data: Log[];
            prev_page_url: string | null;
            next_page_url: string | null;
        };
    } = $props();

    const events = {
        login: 'activityLog.login',
        login_failed: 'activityLog.loginFailed',
        logout: 'activityLog.logout',
        profile_updated: 'activityLog.profileUpdated',
        password_changed: 'activityLog.passwordChanged',
        password_reset: 'activityLog.passwordReset',
        login_blocked: 'activityLog.loginBlocked',
        ip_blocked: 'activityLog.ipBlocked',
        ip_unblocked: 'activityLog.ipUnblocked',
        site_updated: 'activityLog.siteUpdated',
    } satisfies Record<string, MessageKey>;

    const pageLink =
        'rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:border-slate-800 dark:hover:bg-slate-800';

    const warnings = ['login_failed', 'login_blocked'];

    const canBlock = (ip: string | null): ip is string =>
        ip !== null &&
        ip !== currentIp &&
        !blockedIps.some((blocked) => blocked.ip_address === ip);

    const block = (ip: string) =>
        withConfirmedPassword(() =>
            router.post(
                store().url,
                { ip_address: ip },
                { preserveScroll: true },
            ),
        );

    const unblock = (id: number) =>
        withConfirmedPassword(() =>
            router.delete(destroy(id).url, { preserveScroll: true }),
        );

    const form = useForm({ ip_address: '' });

    const submit = (event: SubmitEvent) => {
        event.preventDefault();

        void withConfirmedPassword(() =>
            form.post(store().url, {
                preserveScroll: true,
                onSuccess: () => form.reset(),
            }),
        );
    };
</script>

<AppHead title={t('activityLog.title')} />

<FormSection
    title={t('activityLog.title')}
    description={t('activityLog.description')}
>
    {#if logs.data.length === 0}
        <p class="text-sm text-muted-foreground">{t('activityLog.empty')}</p>
    {:else}
        <ul
            class="divide-y divide-slate-100 rounded-xl border border-slate-200 dark:divide-slate-800 dark:border-slate-800"
        >
            {#each logs.data as log (log.id)}
                <li
                    class="flex flex-col justify-between gap-1 px-4 py-3 sm:flex-row sm:items-center sm:gap-4"
                >
                    <div class="min-w-0">
                        <p
                            class="text-sm font-semibold {warnings.includes(
                                log.event,
                            )
                                ? 'text-rose-600 dark:text-rose-400'
                                : ''}"
                        >
                            {t(events[log.event])}
                        </p>
                        <p class="truncate text-xs text-muted-foreground">
                            {deviceName(log.userAgent ?? '') ||
                                t('activityLog.unknownDevice')}
                            {#if log.ipAddress}
                                · {log.ipAddress}
                            {/if}
                        </p>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <time
                            class="shrink-0 text-xs text-muted-foreground"
                            datetime={log.createdAt}
                        >
                            {formatDate(new Date(log.createdAt), currentLocale(), {
                                dateStyle: 'medium',
                                timeStyle: 'short',
                            })}
                        </time>
                        {#if canBlock(log.ipAddress)}
                            <Button
                                variant="outline"
                                size="sm"
                                aria-label="{t('blockedIp.block')} {log.ipAddress}"
                                onclick={() => block(log.ipAddress as string)}
                            >
                                {t('blockedIp.block')}
                            </Button>
                        {/if}
                    </div>
                </li>
            {/each}
        </ul>
    {/if}

    {#if logs.prev_page_url || logs.next_page_url}
        <nav class="flex justify-end gap-2" aria-label={t('activityLog.pages')}>
            {#if logs.prev_page_url}
                <Link href={logs.prev_page_url} class={pageLink}>
                    {t('table.previous')}
                </Link>
            {/if}
            {#if logs.next_page_url}
                <Link href={logs.next_page_url} class={pageLink}>
                    {t('table.next')}
                </Link>
            {/if}
        </nav>
    {/if}
</FormSection>

<FormSection
    title={t('blockedIp.title')}
    description={t('blockedIp.description')}
>
    <form onsubmit={submit} class="space-y-2">
        <div class="flex gap-2">
            <Input
                name="ip_address"
                required
                aria-label={t('blockedIp.address')}
                placeholder="203.0.113.10"
                bind:value={form.ip_address}
            />
            <Button type="submit" disabled={form.processing}>
                {t('blockedIp.block')}
            </Button>
        </div>
        <InputError message={form.errors.ip_address} />
        <p class="text-xs text-muted-foreground">
            {t('blockedIp.current', { ip: currentIp })}
        </p>
    </form>

    {#if blockedIps.length === 0}
        <p class="text-sm text-muted-foreground">{t('blockedIp.empty')}</p>
    {:else}
        <ul class="divide-y divide-slate-100 dark:divide-slate-800">
            {#each blockedIps as blocked (blocked.id)}
                <li class="flex items-center justify-between gap-3 py-2">
                    <span class="truncate font-mono text-sm">
                        {blocked.ip_address}
                    </span>
                    <Button
                        variant="outline"
                        size="sm"
                        aria-label="{t(
                            'blockedIp.unblock',
                        )} {blocked.ip_address}"
                        onclick={() => unblock(blocked.id)}
                    >
                        {t('blockedIp.unblock')}
                    </Button>
                </li>
            {/each}
        </ul>
    {/if}
</FormSection>
