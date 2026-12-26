<script lang="ts">
    import X from '@lucide/svelte/icons/x';
    import { Dialog } from 'bits-ui';
    import type { Snippet } from 'svelte';
    import { t } from '@/lib/i18n';

    let {
        open = $bindable(false),
        title,
        description,
        children,
        footer,
    }: {
        open?: boolean;
        title: string;
        description?: string;
        children?: Snippet;
        footer?: Snippet;
    } = $props();
</script>

<Dialog.Root bind:open>
    <Dialog.Portal>
        <Dialog.Overlay class="fixed inset-0 z-50 bg-slate-950/50" />
        <Dialog.Content
            class="fixed top-1/2 left-1/2 z-50 max-h-[calc(100vh-2rem)] w-[calc(100%-2rem)] max-w-lg -translate-x-1/2 -translate-y-1/2 overflow-y-auto rounded-2xl bg-white dark:bg-slate-900 p-6 text-slate-900 dark:text-slate-100 shadow-2xl"
        >
            <Dialog.Title class="pr-8 text-lg font-semibold">
                {title}
            </Dialog.Title>
            {#if description}
                <Dialog.Description class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    {description}
                </Dialog.Description>
            {/if}
            {#if children}
                <div class="mt-4">{@render children()}</div>
            {/if}
            {#if footer}
                <div
                    class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"
                >
                    {@render footer()}
                </div>
            {/if}
            <Dialog.Close
                class="absolute top-4 right-4 rounded-lg p-1.5 text-slate-500 dark:text-slate-400 hover:bg-slate-100 focus-visible:ring-4 focus-visible:ring-brand-100 focus-visible:outline-hidden"
                aria-label={t('common.close')}
            >
                <X class="size-4" />
            </Dialog.Close>
        </Dialog.Content>
    </Dialog.Portal>
</Dialog.Root>
