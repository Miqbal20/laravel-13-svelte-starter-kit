<script lang="ts">
    import { formatDate } from '@/lib/format';
    import { currentLocale, t } from '@/lib/i18n';

    /** One value from 0 to 100 per day, Monday first. */
    let { values }: { values: number[] } = $props();

    const max = $derived(Math.max(...values, 1));

    // 2024-01-01 was a Monday.
    const dayName = (index: number) =>
        formatDate(new Date(2024, 0, 1 + index), currentLocale(), {
            weekday: 'short',
        });

    // One hue: the larger the value, the darker the bar.
    const tone = (value: number) => {
        const share = value / max;

        if (share >= 0.95) {
            return 'bg-brand-500';
        }

        return share >= 0.75
            ? 'bg-brand-300 dark:bg-brand-400/70'
            : 'bg-brand-200 dark:bg-brand-500/35';
    };
</script>

<ul
    class="mt-8 flex h-52 items-end gap-3 border-b border-slate-100 sm:gap-5 dark:border-slate-800"
    aria-label={t('dashboard.activityTitle')}
>
    {#each values as value, index (index)}
        <li class="flex h-full flex-1 flex-col justify-end">
            <!-- The whole column is the hover and focus target -->
            <button
                type="button"
                class="group relative flex h-full w-full cursor-default flex-col justify-end rounded-t-lg focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                aria-label="{dayName(index)}: {value}"
            >
                <span
                    class="relative w-full rounded-t-[4px] {tone(value)}"
                    style="height: {value}%"
                >
                    <span
                        class="pointer-events-none absolute -top-7 left-1/2 hidden -translate-x-1/2 rounded-md bg-slate-900 px-2 py-1 text-[11px] font-semibold text-white group-hover:block group-focus-visible:block dark:bg-slate-100 dark:text-slate-900"
                    >
                        {value}
                    </span>
                </span>
            </button>
        </li>
    {/each}
</ul>
<div class="mt-2 flex gap-3 sm:gap-5" aria-hidden="true">
    {#each values as _, index (index)}
        <span class="flex-1 text-center text-[10px] text-slate-500">
            {dayName(index)}
        </span>
    {/each}
</div>
