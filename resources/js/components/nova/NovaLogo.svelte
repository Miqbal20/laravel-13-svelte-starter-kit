<script lang="ts">
    import { page } from '@inertiajs/svelte';

    /** Show the mark alone; the name stays readable to screen readers. */
    let { compact = false }: { compact?: boolean } = $props();

    const site = $derived(page.props.site);
</script>

<span class="flex items-center gap-3">
    {#if site.logoUrl}
        <img src={site.logoUrl} alt="" class="h-9 w-9 rounded-xl object-contain" />
    {:else}
        <span
            class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white"
        >
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                <path
                    d="M12 2.8 14.4 9.6 21.2 12l-6.8 2.4L12 21.2l-2.4-6.8L2.8 12l6.8-2.4L12 2.8Z"
                    fill="currentColor"
                />
            </svg>
        </span>
    {/if}
    <span class={compact
            ? 'sr-only'
            : 'max-w-40 truncate text-lg font-bold tracking-tight'}>
        {#if site.title === 'Nova'}
            nova<span class="text-brand-600">.</span>
        {:else}
            {site.title}
        {/if}
    </span>
</span>
