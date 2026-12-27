<?php

namespace Tests\Feature\Settings;

use App\Enums\ActivityEvent;
use App\Models\ActivityLog;
use App\Models\BlockedIp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlockedIpTest extends TestCase
{
    use RefreshDatabase;

    private const OTHER = '203.0.113.10';

    private function confirmed(User $user): static
    {
        return $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);
    }

    public function test_a_user_can_block_and_unblock_an_address()
    {
        $user = User::factory()->create();

        $this->confirmed($user)->post(route('blocked-ips.store'), ['ip_address' => self::OTHER])
            ->assertSessionHasNoErrors();
        $this->assertTrue(BlockedIp::blocks($user, self::OTHER));

        $this->confirmed($user)->delete(route('blocked-ips.destroy', BlockedIp::sole()));
        $this->assertFalse(BlockedIp::blocks($user, self::OTHER));
    }

    public function test_the_current_address_and_nonsense_are_refused()
    {
        $user = User::factory()->create();

        foreach (['127.0.0.1', 'not-an-ip'] as $value) {
            $this->confirmed($user)->post(route('blocked-ips.store'), ['ip_address' => $value])
                ->assertSessionHasErrors('ip_address');
        }

        $this->assertSame(0, BlockedIp::count());
    }

    public function test_blocking_needs_a_confirmed_password()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('blocked-ips.store'), ['ip_address' => self::OTHER])
            ->assertRedirect(route('password.confirm'));

        $this->assertSame(0, BlockedIp::count());
    }

    public function test_a_user_cannot_remove_another_users_block()
    {
        $blocked = BlockedIp::create(['user_id' => User::factory()->create()->id, 'ip_address' => self::OTHER]);

        $this->confirmed(User::factory()->create())
            ->delete(route('blocked-ips.destroy', $blocked))
            ->assertNotFound();

        $this->assertModelExists($blocked);
    }

    public function test_a_blocked_address_cannot_sign_in_to_that_account_only()
    {
        [$user, $other] = User::factory()->count(2)->create();
        BlockedIp::create(['user_id' => $user->id, 'ip_address' => self::OTHER]);
        $from = ['REMOTE_ADDR' => self::OTHER];

        $this->withServerVariables($from)
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => __('auth.failed')]);
        $this->assertGuest();
        $this->assertSame([ActivityEvent::LoginBlocked], ActivityLog::get()->pluck('event')->all());

        $this->withServerVariables($from)
            ->post(route('login.store'), ['email' => $other->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($other);
    }

    public function test_an_open_session_ends_once_its_address_is_blocked()
    {
        $user = User::factory()->create();
        BlockedIp::create(['user_id' => $user->id, 'ip_address' => self::OTHER]);

        $this->actingAs($user)
            ->withServerVariables(['REMOTE_ADDR' => self::OTHER])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
