<script lang="ts">
    import { page, router } from '@inertiajs/svelte';
    import ChevronDown from '@lucide/svelte/icons/chevron-down';
    import LogOut from '@lucide/svelte/icons/log-out';
    import { DropdownMenu } from 'bits-ui';
    import { initials } from '@/lib/format';
    import { t } from '@/lib/i18n';
    import { logout } from '@/routes';

    const user = $derived(page.props.auth.user);

    const signOut = () => {
        router.flushAll();
        router.post(logout().url);
    };
</script>

<DropdownMenu.Root>
    <DropdownMenu.Trigger
        class="flex items-center gap-3 rounded-xl p-1 focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden"
        aria-label={t('profile.menu')}
    >
        <span
            class="grid h-9 w-9 place-items-center rounded-full bg-amber-100 text-xs font-bold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300"
        >
            {initials(user.name)}
        </span>
        <span class="hidden max-w-40 truncate text-xs font-semibold sm:block">
            {user.name}
        </span>
        <ChevronDown class="hidden size-3 text-slate-500 sm:block" />
    </DropdownMenu.Trigger>
    <DropdownMenu.Portal>
        <DropdownMenu.Content
            align="end"
            preventScroll={false}
            sideOffset={8}
            class="z-50 w-60 rounded-xl border border-slate-200 bg-white p-1.5 text-slate-900 shadow-soft dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100"
        >
            <div class="px-2.5 py-2">
                <p class="truncate text-sm font-semibold">{user.name}</p>
                <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                    {user.email}
                </p>
            </div>
            <DropdownMenu.Separator
                class="my-1 h-px bg-slate-100 dark:bg-slate-800"
            />
            <DropdownMenu.Item
                class="flex cursor-pointer items-center gap-2 rounded-lg px-2.5 py-2 text-sm outline-hidden data-highlighted:bg-slate-100 dark:data-highlighted:bg-slate-800"
                onSelect={signOut}
                data-test="logout-button"
            >
                <LogOut class="size-4" />
                {t('auth.logout')}
            </DropdownMenu.Item>
        </DropdownMenu.Content>
    </DropdownMenu.Portal>
</DropdownMenu.Root>
