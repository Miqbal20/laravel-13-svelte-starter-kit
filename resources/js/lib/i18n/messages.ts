const en = {
    'common.dashboard': 'Dashboard',
    'common.login': 'Log in',
    'common.close': 'Close',
    'language.switch': 'Ganti ke Bahasa Indonesia',
    'theme.toggle': 'Toggle dark mode',
    'nav.features': 'Features',
    'nav.about': 'About',
    'nav.contact': 'Contact',
    'nav.main': 'Main navigation',
    'nav.home': 'Nova home',
    'landing.title': 'Starter template',
    'landing.description': 'Nova — a clean, simple starter template.',
    'landing.getStarted': 'Get started',
    'landing.badge': 'A simple starting point for your next big idea',
    'landing.headline': 'Build better work.',
    'landing.headlineAccent': 'Move faster.',
    'landing.intro':
        'A clean, flexible workspace to bring your projects, people, and progress into one place.',
    'landing.startBuilding': 'Start building',
    'landing.calmTitle': 'A calmer way to work',
    'landing.calmText': 'Made for focused teams and makers.',
    'landing.featuresEyebrow': 'Everything in one place',
    'landing.featuresTitle': 'Less busywork, more progress.',
    'landing.featuresText':
        'A few thoughtful tools to keep your day organized and your team moving forward.',
    'landing.overviewTitle': 'Clear overview',
    'landing.overviewText':
        'See the important numbers and updates without digging through multiple screens.',
    'landing.workflowsTitle': 'Simple workflows',
    'landing.workflowsText':
        'Keep everyday work tidy with a straightforward, predictable interface.',
    'landing.focusTitle': 'Focused by design',
    'landing.focusText':
        'A calm visual system that keeps attention on the work, not the interface.',
    'landing.ctaEyebrow': 'Ready when you are',
    'landing.ctaTitle': 'Give your next idea a place to grow.',
    'landing.ctaText': 'Start with the essentials. Make it yours as you go.',
    'landing.createWorkspace': 'Create your workspace',
    'landing.rights': 'All rights reserved.',
    'preview.title': 'Workspace overview',
    'preview.statusTitle': 'All systems clear',
    'preview.statusText': 'Everything is on track',
    'table.search': 'Search',
    'table.emptyTitle': 'Nothing found',
    'table.emptyText': 'Try changing your search or filter.',
    'table.showing': 'Showing {from}–{to} of {total}',
    'table.page': 'Page {page} of {pageCount}',
    'table.previous': 'Previous',
    'table.next': 'Next',
};

export type MessageKey = keyof typeof en;

// Typed against `en`, so a missing or unknown key fails the type check.
const id: Record<MessageKey, string> = {
    'common.dashboard': 'Dasbor',
    'common.login': 'Masuk',
    'common.close': 'Tutup',
    'language.switch': 'Switch to English',
    'theme.toggle': 'Ganti mode gelap',
    'nav.features': 'Fitur',
    'nav.about': 'Tentang',
    'nav.contact': 'Kontak',
    'nav.main': 'Navigasi utama',
    'nav.home': 'Beranda Nova',
    'landing.title': 'Template awal',
    'landing.description': 'Nova — template awal yang bersih dan sederhana.',
    'landing.getStarted': 'Mulai',
    'landing.badge': 'Titik awal sederhana untuk ide besar berikutnya',
    'landing.headline': 'Kerja lebih baik.',
    'landing.headlineAccent': 'Lebih cepat.',
    'landing.intro':
        'Ruang kerja yang bersih dan fleksibel untuk menyatukan proyek, tim, dan progres di satu tempat.',
    'landing.startBuilding': 'Mulai membangun',
    'landing.calmTitle': 'Cara kerja yang lebih tenang',
    'landing.calmText': 'Dibuat untuk tim dan kreator yang fokus.',
    'landing.featuresEyebrow': 'Semua di satu tempat',
    'landing.featuresTitle': 'Lebih sedikit repot, lebih banyak progres.',
    'landing.featuresText':
        'Beberapa alat yang dirancang matang agar hari Anda rapi dan tim terus maju.',
    'landing.overviewTitle': 'Ringkasan jelas',
    'landing.overviewText':
        'Lihat angka dan kabar penting tanpa membuka banyak layar.',
    'landing.workflowsTitle': 'Alur sederhana',
    'landing.workflowsText':
        'Pekerjaan harian tetap rapi dengan antarmuka yang lugas dan mudah ditebak.',
    'landing.focusTitle': 'Dirancang untuk fokus',
    'landing.focusText':
        'Tampilan yang tenang, sehingga perhatian tertuju pada pekerjaan, bukan antarmukanya.',
    'landing.ctaEyebrow': 'Siap kapan saja',
    'landing.ctaTitle': 'Beri ide Anda berikutnya tempat untuk tumbuh.',
    'landing.ctaText': 'Mulai dari yang penting. Sesuaikan sambil berjalan.',
    'landing.createWorkspace': 'Buat ruang kerja',
    'landing.rights': 'Hak cipta dilindungi.',
    'preview.title': 'Ringkasan ruang kerja',
    'preview.statusTitle': 'Semua aman',
    'preview.statusText': 'Semuanya sesuai jadwal',
    'table.search': 'Cari',
    'table.emptyTitle': 'Tidak ada hasil',
    'table.emptyText': 'Coba ubah pencarian atau filter.',
    'table.showing': 'Menampilkan {from}–{to} dari {total}',
    'table.page': 'Halaman {page} dari {pageCount}',
    'table.previous': 'Sebelumnya',
    'table.next': 'Berikutnya',
};

export const messages = { en, id };

export type Locale = keyof typeof messages;

export function translate(
    locale: string,
    key: MessageKey,
    params: Record<string, string | number> = {},
): string {
    const dictionary = locale === 'id' ? messages.id : messages.en;

    return dictionary[key].replace(/\{(\w+)\}/g, (match, name: string) =>
        String(params[name] ?? match),
    );
}
