<script lang="ts">
    import type { Snippet } from 'svelte';

    let {
        label,
        value,
        hint,
        trend,
        tone = 'bg-brand-50 dark:bg-brand-500/15 text-brand-600 dark:text-brand-400',
        icon,
    }: {
        label: string;
        value: string | number;
        hint?: string;
        trend?: string;
        tone?: string;
        icon?: Snippet;
    } = $props();
</script>

<article
    class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 text-slate-950 dark:text-slate-50 shadow-xs"
>
    <div class="flex items-center justify-between">
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{label}</p>
        {#if icon}
            <span
                class="grid h-9 w-9 place-items-center rounded-xl {tone}"
                aria-hidden="true"
            >
                {@render icon()}
            </span>
        {/if}
    </div>
    <div class="mt-4 flex items-end justify-between">
        <p class="text-3xl font-bold tracking-tight">{value}</p>
        {#if trend}
            <span
                class="rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:text-emerald-300"
            >
                {trend}
            </span>
        {/if}
    </div>
    {#if hint}
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{hint}</p>
    {/if}
</article>
