<script lang="ts">
    let { value, label }: { value: number; label: string } = $props();

    const fill = $derived(
        value >= 100
            ? '[&::-moz-progress-bar]:bg-emerald-500 [&::-webkit-progress-value]:bg-emerald-500'
            : '[&::-moz-progress-bar]:bg-brand-500 [&::-webkit-progress-value]:bg-brand-500',
    );
</script>

<div class="flex items-center gap-3">
    <progress
        class="h-1.5 w-24 overflow-hidden rounded-full [&::-webkit-progress-bar]:bg-slate-100 dark:[&::-webkit-progress-bar]:bg-slate-800 {fill}"
        max="100"
        {value}
        aria-label={label}
    ></progress>
    <span class="text-xs text-slate-500">{value}%</span>
</div>
