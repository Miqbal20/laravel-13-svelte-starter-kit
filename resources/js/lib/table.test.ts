import { describe, expect, it } from 'vite-plus/test';
import { filterRows, pageList, paginate } from './table';

const rows = [
    { name: 'Website redesign', status: 'On track' },
    { name: 'Mobile app', status: 'Planning' },
    { name: 'Brand website', status: 'Planning' },
];
const text = (row: (typeof rows)[number]) => row.name;
const status = (row: (typeof rows)[number]) => row.status;

describe('filterRows', () => {
    it('searches without regard to case or surrounding spaces', () => {
        expect(filterRows(rows, '  WEBSITE ', text)).toHaveLength(2);
    });

    it('combines search and status', () => {
        expect(filterRows(rows, 'website', text, 'Planning', status)).toEqual([
            rows[2],
        ]);
    });

    it('returns nothing when nothing matches', () => {
        expect(filterRows(rows, 'payroll', text)).toEqual([]);
    });
});

describe('paginate', () => {
    it('returns the rows of the requested page', () => {
        expect(paginate(rows, 2, 2)).toMatchObject({
            rows: [rows[2]],
            pageCount: 2,
            from: 3,
            to: 3,
        });
    });

    it('keeps the page inside the valid range', () => {
        expect(paginate(rows, 9, 2).page).toBe(2);
        expect(paginate(rows, 0, 2).page).toBe(1);
    });

    it('handles an empty list', () => {
        expect(paginate([], 1, 2)).toMatchObject({
            page: 1,
            pageCount: 1,
            from: 0,
            to: 0,
        });
    });
});

describe('pageList', () => {
    it('lists every page when there are few', () => {
        expect(pageList(1, 1)).toEqual([1]);
        expect(pageList(2, 3)).toEqual([1, 2, 3]);
    });

    it('marks skipped pages with a gap', () => {
        expect(pageList(1, 9)).toEqual([1, 2, null, 9]);
        expect(pageList(5, 9)).toEqual([1, null, 4, 5, 6, null, 9]);
    });
});
