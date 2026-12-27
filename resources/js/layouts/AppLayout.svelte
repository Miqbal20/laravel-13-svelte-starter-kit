<script lang="ts">
    import Bell from '@lucide/svelte/icons/bell';
    import Menu from '@lucide/svelte/icons/menu';
    import PanelLeftClose from '@lucide/svelte/icons/panel-left-close';
    import PanelLeftOpen from '@lucide/svelte/icons/panel-left-open';
    import Search from '@lucide/svelte/icons/search';
    import { Dialog } from 'bits-ui';
    import type { Snippet } from 'svelte';
    import { page } from '@inertiajs/svelte';
    import ConfirmPasswordModal from '@/components/nova/ConfirmPasswordModal.svelte';
    import LanguageToggle from '@/components/nova/LanguageToggle.svelte';
    import ProfileMenu from '@/components/nova/ProfileMenu.svelte';
    import SidebarNav from '@/components/nova/SidebarNav.svelte';
    import ThemeToggle from '@/components/nova/ThemeToggle.svelte';
    import { Button } from '@/components/ui/button';
    import { Toaster } from '@/components/ui/sonner';
    import { t } from '@/lib/i18n';
    import type { MessageKey } from '@/lib/i18n';
    import type { BreadcrumbItem } from '@/types';

    let {
        titleKey,
        breadcrumbs = [],
        children,
    }: {
        titleKey?: MessageKey;
        breadcrumbs?: BreadcrumbItem[];
        children?: Snippet;
    } = $props();

    let menuOpen = $state(false);

    // Desktop only. The cookie lets the server render the same state next time.
    let sidebarOpen = $state(page.props.sidebarOpen);

    const toggleSidebar = () => {
        sidebarOpen = !sidebarOpen;
        document.cookie = `sidebar_state=${sidebarOpen}; path=/; max-age=31536000; SameSite=Lax`;
    };

    const title = $derived(
        titleKey ? t(titleKey) : (breadcrumbs.at(-1)?.title ?? ''),
    );
    const panel =
        'flex flex-col overflow-y-auto border-r border-slate-200 bg-white text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100';
</script>

<div
    class="min-h-screen bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100"
>
    <aside
        id="app-sidebar"
        class="{panel} fixed inset-y-0 left-0 z-40 hidden lg:flex {sidebarOpen
            ? 'w-64'
            : 'w-20'}"
    >
        <SidebarNav collapsed={!sidebarOpen} />
    </aside>

    <div class="min-w-0 {sidebarOpen ? 'lg:pl-64' : 'lg:pl-20'}">
        <header
            class="sticky top-0 z-30 flex h-20 items-center justify-between gap-2 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8 dark:border-slate-800 dark:bg-slate-900/90"
        >
            <div class="flex items-center gap-3">
                <Button
                    variant="ghost"
                    size="icon"
                    class="hidden text-slate-600 lg:inline-flex dark:text-slate-300"
                    aria-label={sidebarOpen
                        ? t('sidebar.collapse')
                        : t('sidebar.expand')}
                    title={sidebarOpen ? t('sidebar.collapse') : t('sidebar.expand')}
                    aria-expanded={sidebarOpen}
                    onclick={toggleSidebar}
                >
                    {#if sidebarOpen}
                        <PanelLeftClose class="size-4" />
                    {:else}
                        <PanelLeftOpen class="size-4" />
                    {/if}
                </Button>
                <Dialog.Root bind:open={menuOpen}>
                    <Dialog.Trigger
                        class="grid h-10 w-10 place-items-center rounded-lg border border-slate-200 text-slate-600 focus-visible:ring-4 focus-visible:ring-brand-300 focus-visible:outline-hidden lg:hidden dark:border-slate-800 dark:text-slate-300"
                        aria-label={t('sidebar.open')}
                    >
                        <Menu class="size-4" />
                    </Dialog.Trigger>
                    <Dialog.Portal>
                        <Dialog.Overlay
                            class="fixed inset-0 z-40 bg-slate-950/40"
                        />
                        <Dialog.Content class="{panel} fixed inset-y-0 left-0 z-50 w-64">
                            <Dialog.Title class="sr-only">
                                {t('nav.main')}
                            </Dialog.Title>
                            <SidebarNav
                                onNavigate={() => (menuOpen = false)}
                            />
                        </Dialog.Content>
                    </Dialog.Portal>
                </Dialog.Root>
                <span class="font-bold lg:hidden">
                    {page.props.site.title}
                </span>
                <div class="hidden lg:block">
                    <p class="text-sm font-semibold">{title}</p>
                    <p class="mt-0.5 text-xs text-slate-500">
                        {t('sidebar.workspace')} / {title}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1 sm:gap-3">
                <!-- Search and notifications are not built yet -->
                <label
                    class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-100 md:flex dark:border-slate-800 dark:bg-slate-950 dark:focus-within:ring-brand-900"
                >
                    <Search class="size-3.5 text-slate-400" />
                    <input
                        class="w-36 bg-transparent text-xs outline-hidden placeholder:text-slate-500"
                        placeholder={t('header.search')}
                        aria-label={t('header.search')}
                    />
                </label>
                <Button
                    variant="ghost"
                    size="icon"
                    class="text-slate-600 dark:text-slate-300"
                    aria-label={t('header.notifications')}
                >
                    <Bell class="size-4" />
                </Button>
                <LanguageToggle />
                <ThemeToggle />
                <ProfileMenu />
            </div>
        </header>

        <main>
            {@render children?.()}
        </main>
    </div>
    <ConfirmPasswordModal />
    <Toaster />
</div>
