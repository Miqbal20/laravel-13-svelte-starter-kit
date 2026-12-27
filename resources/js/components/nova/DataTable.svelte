<script lang="ts" generics="T">
    import type { Snippet } from 'svelte';
    import { Button } from '@/components/ui/button';
    import { t } from '@/lib/i18n';
    import { filterRows, pageList, paginate } from '@/lib/table';

    type Column = { key: string; label: string };
    type Filter = {
        label: string;
        options: string[];
        value: (row: T) => string;
        /** Text shown for an option. Defaults to the option itself. */
        optionLabel?: (option: string) => string;
    };

    let {
        rows,
        columns,
        rowKey,
        cell,
        title,
        description,
        searchText,
        searchPlaceholder,
        query = $bindable(''),
        filter,
        pageSize = 10,
        paginated = true,
        emptyTitle,
        emptyDescription,
        actions,
        status = $bindable('all'),
        page = $bindable(1),
        highlightKey = null,
    }: {
        rows: T[];
        columns: Column[];
        rowKey: (row: T) => string | number;
        cell: Snippet<[T, string]>;
        title: string;
        description?: string;
        /** Text that the search box matches against. Omit to hide the box. */
        searchText?: (row: T) => string;
        searchPlaceholder?: string;
        query?: string;
        filter?: Filter;
        pageSize?: number;
        /** Set to false to show every row without the page controls. */
        paginated?: boolean;
        emptyTitle?: string;
        emptyDescription?: string;
        /** Extra controls on the right of the header. */
        actions?: Snippet;
        status?: string;
        page?: number;
        /** The row with this key glows for a moment. */
        highlightKey?: string | number | null;
    } = $props();

    const matches = $derived(
        filterRows(
            rows,
            query,
            searchText ?? (() => ''),
            status,
            filter?.value,
        ),
    );
    const view = $derived(paginate(matches, page, paginated ? pageSize : matches.length || 1));

    // Start again from the first page when the search or filter changes.
    $effect(() => {
        void query;
        void status;
        page = 1;
    });

    const control =
        'rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-3 py-2 text-xs text-slate-700 dark:text-slate-300 focus-visible:border-brand-500 focus-visible:ring-4 focus-visible:ring-brand-100 focus-visible:outline-hidden';
</script>

<section
    class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 shadow-xs"
>
    <div
        class="flex flex-col gap-4 border-b border-slate-100 dark:border-slate-800 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6"
    >
        <div>
            <h2 class="font-semibold">{title}</h2>
            {#if description}
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{description}</p>
            {/if}
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            {#if searchText}
                <input
                    type="search"
                    bind:value={query}
                    placeholder={searchPlaceholder ?? t('table.search')}
                    aria-label={searchPlaceholder ?? t('table.search')}
                    class="{control} sm:w-48"
                />
            {/if}
            {#if filter}
                <select
                    bind:value={status}
                    aria-label={filter.label}
                    class={control}
                >
                    <option value="all">{filter.label}</option>
                    {#each filter.options as option (option)}
                        <option value={option}>
                            {filter.optionLabel?.(option) ?? option}
                        </option>
                    {/each}
                </select>
            {/if}
            {@render actions?.()}
        </div>
    </div>

    {#if view.total > 0}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead
                    class="bg-slate-50 dark:bg-slate-950 text-[11px] font-semibold tracking-wider text-slate-500 dark:text-slate-400 uppercase"
                >
                    <tr>
                        {#each columns as column (column.key)}
                            <th scope="col" class="px-6 py-3">
                                {column.label}
                            </th>
                        {/each}
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
                    {#each view.rows as row (rowKey(row))}
                        <tr
                            class={rowKey(row) === highlightKey
                                ? 'row-highlight'
                                : ''}
                        >
                            {#each columns as column (column.key)}
                                <td class="px-6 py-4">
                                    {@render cell(row, column.key)}
                                </td>
                            {/each}
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>
    {:else}
        <div class="px-6 py-12 text-center">
            <p class="font-semibold">{emptyTitle ?? t('table.emptyTitle')}</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{emptyDescription ?? t('table.emptyText')}</p>
        </div>
    {/if}

    {#if paginated}
        <div
            class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 dark:border-slate-800 px-5 py-4 sm:px-6"
        >
            <p class="text-xs text-slate-500 dark:text-slate-400" aria-live="polite">
                {t('table.showing', {
                    from: view.from,
                    to: view.to,
                    total: view.total,
                })}
            </p>
            <div class="flex items-center gap-2">
                <Button
                    variant="outline"
                    size="sm"
                    class="border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300"
                    disabled={view.page <= 1}
                    onclick={() => (page = view.page - 1)}
                >
                    {t('table.previous')}
                </Button>
                {#each pageList(view.page, view.pageCount) as number, index (index)}
                    {#if number === null}
                        <span class="text-xs text-slate-500" aria-hidden="true">
                            …
                        </span>
                    {:else}
                        <Button
                            variant={number === view.page
                                ? 'default'
                                : 'ghost'}
                            size="sm"
                            class="min-w-8"
                            aria-label={t('table.page', {
                                page: number,
                                pageCount: view.pageCount,
                            })}
                            aria-current={number === view.page
                                ? 'page'
                                : undefined}
                            onclick={() => (page = number)}
                        >
                            {number}
                        </Button>
                    {/if}
                {/each}
                <Button
                    variant="outline"
                    size="sm"
                    class="border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300"
                    disabled={view.page >= view.pageCount}
                    onclick={() => (page = view.page + 1)}
                >
                    {t('table.next')}
                </Button>
            </div>
        </div>
    {/if}
</section>
