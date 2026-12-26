<script lang="ts">
    import type { Snippet } from 'svelte';

    let {
        title,
        description,
        children,
        footer,
    }: {
        title: string;
        description?: string;
        children: Snippet;
        footer?: Snippet;
    } = $props();
</script>

<section
    class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 shadow-xs"
>
    <div class="border-b border-slate-100 dark:border-slate-800 px-5 py-5 sm:px-6">
        <h2 class="font-semibold">{title}</h2>
        {#if description}
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{description}</p>
        {/if}
    </div>
    <div class="space-y-5 p-5 sm:p-6">{@render children()}</div>
    {#if footer}
        <div
            class="flex flex-col-reverse gap-3 border-t border-slate-100 dark:border-slate-800 px-5 py-4 sm:flex-row sm:justify-end sm:px-6"
        >
            {@render footer()}
        </div>
    {/if}
</section>
