<script module lang="ts">
    export const layout = {
        titleKey: 'sidebar.settings',
    };
</script>

<script lang="ts">
    import AppearanceTabs from '@/components/AppearanceTabs.svelte';
    import AppHead from '@/components/AppHead.svelte';
    import FormSection from '@/components/nova/FormSection.svelte';
    import { t } from '@/lib/i18n';
</script>

<AppHead title={t('settings.appearance')} />

<FormSection
    title={t('settings.appearance')}
    description={t('settings.appearanceText')}
>
    <AppearanceTabs />
</FormSection>
