<script lang="ts" module>
    const tones = {
        'On track': 'bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
        'In progress': 'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300',
        Planning: 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400',
        Completed: 'bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300',
    };

    export type Status = keyof typeof tones;
    export const statuses = Object.keys(tones) as Status[];
</script>

<script lang="ts">
    let { status }: { status: Status } = $props();
</script>

<span class="rounded-full px-2.5 py-1 text-xs font-medium {tones[status]}">
    {status}
</span>
