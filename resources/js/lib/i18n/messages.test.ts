import { describe, expect, it } from 'vite-plus/test';
import { translate } from './messages';

describe('translate', () => {
    it('returns the text of the requested language', () => {
        expect(translate('id', 'common.login')).toBe('Masuk');
        expect(translate('en', 'common.login')).toBe('Log in');
    });

    it('falls back to English for an unknown language', () => {
        expect(translate('fr', 'common.login')).toBe('Log in');
    });

    it('fills in parameters', () => {
        expect(translate('en', 'table.page', { page: 2, pageCount: 3 })).toBe(
            'Page 2 of 3',
        );
    });
});
