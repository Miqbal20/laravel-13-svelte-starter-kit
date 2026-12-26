<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_default_language_is_english()
    {
        $this->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page->where('locale', 'en'));
    }

    public function test_the_locale_cookie_changes_the_language()
    {
        $this->withUnencryptedCookie('locale', 'id')
            ->get(route('home'))
            ->assertSee('<html lang="id"', false)
            ->assertInertia(fn (Assert $page) => $page->where('locale', 'id'));
    }

    public function test_an_unsupported_language_is_ignored()
    {
        $this->withUnencryptedCookie('locale', 'xx')
            ->get(route('home'))
            ->assertInertia(fn (Assert $page) => $page->where('locale', 'en'));
    }
}
