import { describe, expect, it } from 'vite-plus/test';
import { deviceName, greetingKey, initials } from './format';

describe('deviceName', () => {
    it('names the browser and system', () => {
        expect(
            deviceName(
                'Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 Chrome/1 Safari/537.36 Edg/1',
            ),
        ).toBe('Edge · Windows');
        expect(
            deviceName(
                'Mozilla/5.0 (iPhone; CPU iPhone OS 17 like Mac OS X) Version/17 Safari/604.1',
            ),
        ).toBe('Safari · iOS');
        expect(deviceName('curl/8.0')).toBe('');
    });
});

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
