import { describe, expect, it } from 'vite-plus/test';
import { greetingKey, initials } from './format';

describe('initials', () => {
    it('takes the first letter of the first two words', () => {
        expect(initials('  jordan davis smith ')).toBe('JD');
        expect(initials('Iqbal')).toBe('I');
        expect(initials('')).toBe('');
    });
});

describe('greetingKey', () => {
    it('follows the time of day, including the boundaries', () => {
        expect(greetingKey(0)).toBe('greeting.morning');
        expect(greetingKey(11)).toBe('greeting.morning');
        expect(greetingKey(12)).toBe('greeting.afternoon');
        expect(greetingKey(17)).toBe('greeting.afternoon');
        expect(greetingKey(18)).toBe('greeting.evening');
    });
});
