export function filterRows<T>(
    rows: T[],
    query: string,
    toText: (row: T) => string,
    status: string = 'all',
    toStatus?: (row: T) => string,
): T[] {
    const needle = query.trim().toLowerCase();

    return rows.filter(
        (row) =>
            toText(row).toLowerCase().includes(needle) &&
            (status === 'all' || !toStatus || toStatus(row) === status),
    );
}

export function paginate<T>(rows: T[], page: number, pageSize: number) {
    const pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
    const current = Math.min(Math.max(1, page), pageCount);
    const start = (current - 1) * pageSize;

    return {
        rows: rows.slice(start, start + pageSize),
        page: current,
        pageCount,
        total: rows.length,
        from: rows.length === 0 ? 0 : start + 1,
        to: Math.min(start + pageSize, rows.length),
    };
}
