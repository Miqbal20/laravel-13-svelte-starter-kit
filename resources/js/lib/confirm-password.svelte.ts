import { confirmation } from '@/routes/password';

/** The action waiting for the password, while the dialog is open. */
export const passwordPrompt = $state<{ action: (() => void) | null }>({
    action: null,
});

/**
 * Run an action that needs a recently confirmed password, asking for it in a
 * dialog first when necessary. The server enforces this either way.
 */
export async function withConfirmedPassword(action: () => void) {
    const response = await fetch(confirmation().url, {
        headers: { Accept: 'application/json' },
    });

    if (response.ok && (await response.json()).confirmed) {
        action();
    } else {
        passwordPrompt.action = action;
    }
}
