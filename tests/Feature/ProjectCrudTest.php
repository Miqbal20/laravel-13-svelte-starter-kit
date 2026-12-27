<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = [
        'name' => 'Website redesign',
        'category' => 'Design',
        'status' => 'On track',
        'progress' => 40,
        'due_date' => '2027-01-12',
        'owner' => 'Jordan Davis',
    ];

    public function test_a_user_can_create_update_and_delete_a_project()
    {
        $this->actingAs($user = User::factory()->create());

        $this->post(route('projects.store'), self::DATA)->assertSessionHasNoErrors();
        $project = Project::sole();
        $this->assertSame($user->id, $project->user_id);

        $this->put(route('projects.update', $project), [...self::DATA, 'progress' => 90]);
        $this->assertSame(90, $project->refresh()->progress);

        $this->delete(route('projects.destroy', $project));
        $this->assertModelMissing($project);
    }

    public function test_the_newest_project_is_listed_first()
    {
        $user = User::factory()->create();
        Project::factory()->create(['user_id' => $user->id, 'name' => 'Old', 'created_at' => now()->subDay()]);

        $this->actingAs($user)->post(route('projects.store'), [...self::DATA, 'name' => 'New']);

        $this->get(route('projects'))->assertInertia(fn (Assert $page) => $page
            ->where('projects.0.name', 'New')
            ->where('projects.1.name', 'Old'),
        );
    }

    public function test_bad_input_is_refused()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('projects.store'), [...self::DATA, 'name' => '', 'status' => 'Lost', 'progress' => 101, 'due_date' => 'soon'])
            ->assertSessionHasErrors(['name', 'status', 'progress', 'due_date']);

        $this->assertSame(0, Project::count());
    }

    public function test_users_cannot_see_or_change_each_others_projects()
    {
        $project = Project::factory()->create(['name' => 'Private']);
        $this->actingAs(User::factory()->create());

        $this->get(route('projects'))->assertInertia(fn (Assert $page) => $page->has('projects', 0));
        $this->put(route('projects.update', $project), self::DATA)->assertNotFound();
        $this->delete(route('projects.destroy', $project))->assertNotFound();
        $this->assertSame('Private', $project->refresh()->name);
    }

    public function test_guests_cannot_write()
    {
        $this->post(route('projects.store'), self::DATA)->assertRedirect(route('login'));
        $this->assertSame(0, Project::count());
    }

    public function test_the_dashboard_shows_three_unfinished_projects_and_the_total()
    {
        $user = User::factory()->create();
        Project::factory()->count(4)->create(['user_id' => $user->id]);
        Project::factory()->create(['user_id' => $user->id, 'status' => 'Completed']);

        $this->actingAs($user)->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('totalProjects', 5)
            ->has('activeProjects', 3),
        );
    }
}
