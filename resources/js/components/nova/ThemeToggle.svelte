<script lang="ts">
    import Moon from '@lucide/svelte/icons/moon';
    import Sun from '@lucide/svelte/icons/sun';
    import { Button } from '@/components/ui/button';
    import { t } from '@/lib/i18n';
    import { updateAppearance } from '@/lib/theme.svelte';

    const toggle = () => {
        const isDark = document.documentElement.classList.contains('dark');
        updateAppearance(isDark ? 'light' : 'dark');
    };
</script>

<Button
    variant="ghost"
    size="icon"
    class="text-slate-600 dark:text-slate-300"
    aria-label={t('theme.toggle')}
    title={t('theme.toggle')}
    onclick={toggle}
>
    <Moon class="size-4 dark:hidden" />
    <Sun class="hidden size-4 dark:block" />
</Button>
