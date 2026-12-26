<script lang="ts">
    import { t } from '@/lib/i18n';

    const bars = [
        'h-[36%] bg-brand-100 dark:bg-brand-500/20',
        'h-[55%] bg-brand-200 dark:bg-brand-500/35',
        'h-[44%] bg-brand-100 dark:bg-brand-500/20',
        'h-[72%] bg-brand-300',
        'h-[60%] bg-brand-200 dark:bg-brand-500/35',
        'h-[88%] bg-brand-500',
        'h-[68%] bg-brand-200 dark:bg-brand-500/35',
    ];
    const stats = [
        { accent: 'bg-emerald-100 dark:bg-emerald-500/15', span: '' },
        { accent: 'bg-brand-100 dark:bg-brand-500/20', span: '' },
        { accent: 'bg-amber-100 dark:bg-amber-500/15', span: 'col-span-2 sm:col-span-1' },
    ];
</script>

<!-- Decorative illustration of the product, not real data -->
<div class="relative mx-auto w-full max-w-xl lg:ml-auto" aria-hidden="true">
    <div
        class="absolute -inset-5 rounded-[2rem] bg-linear-to-br from-brand-100 dark:from-brand-900 via-white dark:via-slate-900 to-sky-100 dark:to-slate-900 blur-2xl"
    ></div>
    <div
        class="relative overflow-hidden rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl shadow-slate-900/10"
    >
        <div
            class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-5 py-4"
        >
            <div class="flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
            </div>
            <span class="text-xs font-medium text-slate-400">
                {t('preview.title')}
            </span>
            <span class="h-2 w-10 rounded-full bg-slate-100 dark:bg-slate-800"></span>
        </div>
        <div class="grid grid-cols-[58px_minmax(0,1fr)] sm:grid-cols-[76px_minmax(0,1fr)]">
            <div
                class="space-y-4 border-r border-slate-100 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-950/60 px-3 py-5"
            >
                <div class="mx-auto h-8 w-8 rounded-xl bg-brand-600"></div>
                <div class="mx-auto h-8 w-8 rounded-xl bg-brand-100 dark:bg-brand-500/20"></div>
                <div class="mx-auto h-8 w-8 rounded-xl bg-slate-200 dark:bg-slate-700"></div>
                <div class="mx-auto h-8 w-8 rounded-xl bg-slate-200 dark:bg-slate-700"></div>
                <div class="mx-auto h-8 w-8 rounded-xl bg-slate-200 dark:bg-slate-700"></div>
            </div>
            <div class="p-4 sm:p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="h-3 w-28 rounded bg-slate-200 dark:bg-slate-700"></div>
                        <div class="mt-2 h-2 w-20 rounded bg-slate-100 dark:bg-slate-800"></div>
                    </div>
                    <div class="h-8 w-8 rounded-full bg-slate-100 dark:bg-slate-800"></div>
                </div>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    {#each stats as stat (stat.accent)}
                        <div
                            class="rounded-xl border border-slate-100 dark:border-slate-800 p-3 {stat.span}"
                        >
                            <div class="h-2 w-12 rounded bg-slate-100 dark:bg-slate-800"></div>
                            <div
                                class="mt-3 h-6 w-14 rounded bg-slate-800 dark:bg-slate-200"
                            ></div>
                            <div
                                class="mt-2 h-2 w-16 rounded {stat.accent}"
                            ></div>
                        </div>
                    {/each}
                </div>
                <div class="mt-4 rounded-xl border border-slate-100 dark:border-slate-800 p-4">
                    <div class="flex items-center justify-between">
                        <div class="h-2.5 w-24 rounded bg-slate-200 dark:bg-slate-700"></div>
                        <div class="h-2 w-12 rounded bg-slate-100 dark:bg-slate-800"></div>
                    </div>
                    <div class="mt-5 flex h-32 items-end gap-2 sm:gap-3">
                        {#each bars as bar, index (index)}
                            <div class="flex-1 rounded-t-md {bar}"></div>
                        {/each}
                    </div>
                </div>
                <div
                    class="mt-4 flex items-center gap-3 rounded-xl bg-slate-50 dark:bg-slate-950 p-3"
                >
                    <span class="h-8 w-8 rounded-lg bg-emerald-100 dark:bg-emerald-500/15"></span>
                    <div class="min-w-0 flex-1">
                        <div class="h-2 w-full max-w-28 rounded bg-slate-200 dark:bg-slate-700"></div>
                        <div class="mt-2 h-2 w-20 rounded bg-slate-100 dark:bg-slate-800"></div>
                    </div>
                    <div class="h-5 w-12 rounded-full bg-emerald-100 dark:bg-emerald-500/15"></div>
                </div>
            </div>
        </div>
    </div>
    <div
        class="absolute -bottom-6 -left-7 hidden rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-soft sm:block"
    >
        <div class="flex items-center gap-3">
            <span
                class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400"
            >
                ✓
            </span>
            <div>
                <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                    {t('preview.statusTitle')}
                </p>
                <p class="mt-0.5 text-[11px] text-slate-400">
                    {t('preview.statusText')}
                </p>
            </div>
        </div>
    </div>
</div>
