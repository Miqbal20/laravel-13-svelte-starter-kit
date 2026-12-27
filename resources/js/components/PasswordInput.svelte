<script lang="ts">
    import { Input } from '@/components/ui/input';
    import { t } from '@/lib/i18n';
    import { cn } from '@/lib/utils';

    let {
        class: className = '',
        value = $bindable(),
        ...rest
    } = $props();

    let showPassword = $state(false);
</script>

<div class="relative">
    <Input
        type={showPassword ? 'text' : 'password'}
        class={cn('pr-16', className)}
        bind:value
        {...rest}
    />
    <button
        type="button"
        onclick={() => (showPassword = !showPassword)}
        class="absolute inset-y-0 right-0 rounded-r-xl px-4 text-xs font-semibold text-slate-500 hover:text-slate-800 focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none dark:text-slate-400 dark:hover:text-slate-200"
        aria-label={showPassword ? t('auth.hidePassword') : t('auth.showPassword')}
    >
        {showPassword ? t('auth.hide') : t('auth.show')}
    </button>
</div>
