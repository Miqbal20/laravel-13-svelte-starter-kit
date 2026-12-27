<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get(route('projects'))->assertRedirect(route('login'));
    }

    public function test_unverified_users_can_not_open_the_page()
    {
        $this->actingAs(User::factory()->unverified()->create())
            ->get(route('projects'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_users_can_open_the_page()
    {
        $this->actingAs(User::factory()->create())
            ->get(route('projects'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Projects'));
    }
}
