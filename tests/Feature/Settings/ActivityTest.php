<?php

namespace Tests\Feature\Settings;

use App\Enums\ActivityEvent;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_not_open_the_log()
    {
        $this->get(route('activity.index'))->assertRedirect(route('login'));
    }

    public function test_signing_in_and_out_is_recorded_once_each()
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong']);
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
        $this->post(route('logout'));

        $this->assertSame(
            [ActivityEvent::LoginFailed, ActivityEvent::Login, ActivityEvent::Logout],
            ActivityLog::orderBy('id')->get()->pluck('event')->all(),
        );
        $this->assertSame('127.0.0.1', ActivityLog::first()->ip_address);
    }

    public function test_account_changes_are_recorded()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->patch(route('profile.update'), ['name' => 'New name', 'email' => $user->email]);
        // Saving the same values again changes nothing, so nothing is added.
        $this->patch(route('profile.update'), ['name' => 'New name', 'email' => $user->email]);
        $this->put(route('user-password.update'), [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $this->assertSame(
            [ActivityEvent::ProfileUpdated, ActivityEvent::PasswordChanged],
            ActivityLog::orderBy('id')->get()->pluck('event')->all(),
        );
    }

    public function test_users_only_see_their_own_log()
    {
        $user = User::factory()->create();
        ActivityLog::record($user, ActivityEvent::Login);
        ActivityLog::record(User::factory()->create(), ActivityEvent::Logout);

        $this->actingAs($user)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->get(route('activity.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('settings/Activity')
                ->has('logs.data', 1)
                ->where('logs.data.0.event', 'login'),
            );
    }
}
