<script module lang="ts">
    export const layout = {
        titleKey: 'sidebar.settings',
    };
</script>

<script lang="ts">
    import { Form, page } from '@inertiajs/svelte';
    import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
    import AppHead from '@/components/AppHead.svelte';
    import DeleteUser from '@/components/DeleteUser.svelte';
    import InputError from '@/components/InputError.svelte';
    import FormSection from '@/components/nova/FormSection.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { t } from '@/lib/i18n';
    import { send } from '@/routes/verification';

    const user = $derived(page.props.auth.user);
    const field =
        'h-12 rounded-xl border-slate-200 bg-white px-4 dark:border-slate-800 dark:bg-slate-950';
</script>

<AppHead title={t('settings.profile')} />

<Form {...ProfileController.update.form()} options={{ preserveScroll: true }}>
    {#snippet children({ errors, processing })}
        <FormSection
            title={t('settings.profileTitle')}
            description={t('settings.profileText')}
        >
            <div class="grid gap-2">
                <Label for="name">{t('settings.name')}</Label>
                <Input
                    id="name"
                    name="name"
                    class={field}
                    value={user.name}
                    required
                    autocomplete="name"
                />
                <InputError message={errors.name} />
            </div>

            <div class="grid gap-2">
                <Label for="email">{t('auth.email')}</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    class={field}
                    value={user.email}
                    required
                    autocomplete="username"
                />
                <InputError message={errors.email} />
            </div>

            {#if Boolean(page.props.mustVerifyEmail) && !user.email_verified_at}
                <p class="text-sm text-muted-foreground">
                    {t('settings.unverified')}
                    <TextLink href={send()} as="button">
                        {t('auth.resend')}
                    </TextLink>
                </p>

                {#if page.props.status === 'verification-link-sent'}
                    <p class="text-sm font-medium text-emerald-700" role="status">
                        {t('auth.verifySent')}
                    </p>
                {/if}
            {/if}

            {#snippet footer()}
                <Button
                    type="submit"
                    disabled={processing}
                    data-test="update-profile-button"
                >
                    {t('settings.save')}
                </Button>
            {/snippet}
        </FormSection>
    {/snippet}
</Form>

<DeleteUser />
