<?php

namespace App\Listeners;

use App\Enums\ActivityEvent;
use App\Models\ActivityLog;
use App\Models\BlockedIp;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Validated;
use Illuminate\Validation\ValidationException;

/**
 * Laravel discovers the handle* methods and registers them by event type.
 */
class RecordAuthActivity
{
    /**
     * The password is right, but the address may not use this account.
     * The error is the usual one, so it does not confirm the password.
     */
    public function handleValidated(Validated $event): void
    {
        $user = $event->user;

        if ($user instanceof User && BlockedIp::blocks($user, request()->ip())) {
            ActivityLog::record($user, ActivityEvent::LoginBlocked);

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
    }

    public function handleLogin(Login $event): void
    {
        // A remember cookie from a blocked address is turned away by the middleware.
        if ($event->user instanceof User && BlockedIp::blocks($event->user, request()->ip())) {
            return;
        }

        $this->record($event->user, ActivityEvent::Login);
    }

    public function handleFailed(Failed $event): void
    {
        // Attempts with an unknown email belong to nobody, so they are skipped.
        $this->record($event->user, ActivityEvent::LoginFailed);
    }

    public function handleLogout(Logout $event): void
    {
        $this->record($event->user, ActivityEvent::Logout);
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        $this->record($event->user, ActivityEvent::PasswordReset);
    }

    private function record(mixed $user, ActivityEvent $event): void
    {
        if ($user instanceof User) {
            ActivityLog::record($user, $event);
        }
    }
}
