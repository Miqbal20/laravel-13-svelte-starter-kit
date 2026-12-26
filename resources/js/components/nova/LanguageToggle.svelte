<script lang="ts">
    import { Button } from '@/components/ui/button';
    import { currentLocale, setLocale, t } from '@/lib/i18n';
</script>

<Button
    variant="ghost"
    size="icon"
    class="text-xs font-bold text-slate-600 uppercase dark:text-slate-300"
    aria-label={t('language.switch')}
    title={t('language.switch')}
    onclick={() => setLocale(currentLocale() === 'en' ? 'id' : 'en')}
>
    {currentLocale()}
</Button>
