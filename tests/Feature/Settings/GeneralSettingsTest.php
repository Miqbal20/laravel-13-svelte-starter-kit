<?php

namespace Tests\Feature\Settings;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GeneralSettingsTest extends TestCase
{
    use RefreshDatabase;

    /** A real one-pixel PNG, so the test does not need the GD extension. */
    private function png(string $name): File
    {
        return UploadedFile::fake()->createWithContent($name, (string) base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
        ));
    }

    public function test_guests_cannot_change_the_site()
    {
        $this->post(route('general.update'), ['title' => 'Mine'])->assertRedirect(route('login'));
        $this->assertSame(0, SiteSetting::count());
    }

    public function test_saved_values_reach_the_page_head()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('general.update'), [
                'title' => 'Acme <Studio>',
                'meta_description' => 'What we do',
                'meta_keywords' => 'one, two',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertSee('<title>Acme &lt;Studio&gt;</title>', false)
            ->assertSee('<meta name="description" content="What we do">', false)
            ->assertSee('<meta name="keywords" content="one, two">', false);
        $this->assertSame(1, SiteSetting::count());
    }

    public function test_the_logo_can_be_replaced_and_removed()
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        $this->post(route('general.update'), ['title' => 'Nova', 'logo' => $this->png('a.png')]);
        $first = SiteSetting::current()->logo_path;
        Storage::disk('public')->assertExists($first);

        $this->post(route('general.update'), ['title' => 'Nova', 'logo' => $this->png('b.png')]);
        Storage::disk('public')->assertMissing($first);

        $second = SiteSetting::current()->logo_path;
        $this->post(route('general.update'), ['title' => 'Nova', 'remove_logo' => true]);
        $this->assertNull(SiteSetting::current()->logo_path);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_svg_and_oversized_files_are_refused()
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create());

        foreach ([UploadedFile::fake()->create('a.svg', 2, 'image/svg+xml'), $this->png('big.png')->size(2000)] as $file) {
            $this->post(route('general.update'), ['title' => 'Nova', 'logo' => $file])
                ->assertSessionHasErrors('logo');
        }
    }
}
