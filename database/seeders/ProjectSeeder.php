<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /** name, category, status, progress, due date, owner */
    private const PROJECTS = [
        ['Website redesign', 'Design & development', 'On track', 75, '2027-01-12', 'Jordan Davis'],
        ['Mobile app planning', 'Product strategy', 'In progress', 42, '2027-01-20', 'Morgan Lee'],
        ['Q4 product launch', 'Marketing & release', 'Planning', 18, '2027-02-03', 'Alex Kim'],
        ['Brand identity', 'Visual design system', 'Completed', 100, '2026-12-18', 'Taylor Reed'],
        ['Customer portal', 'Design & development', 'In progress', 30, '2027-02-05', 'Jordan Davis'],
        ['Billing revamp', 'Product strategy', 'In progress', 37, '2027-03-06', 'Morgan Lee'],
        ['Help center content', 'Marketing & release', 'In progress', 44, '2027-04-07', 'Alex Kim'],
        ['Analytics pipeline', 'Data', 'In progress', 51, '2027-02-08', 'Taylor Reed'],
        ['Design tokens', 'Visual design system', 'In progress', 58, '2027-03-09', 'Sam Khan'],
        ['Onboarding emails', 'Marketing & release', 'In progress', 65, '2027-04-10', 'Jordan Davis'],
        ['Search upgrade', 'Design & development', 'In progress', 72, '2027-02-11', 'Morgan Lee'],
        ['Partner program', 'Product strategy', 'Planning', 10, '2027-03-12', 'Alex Kim'],
        ['Landing page refresh', 'Marketing & release', 'Completed', 100, '2026-09-11', 'Taylor Reed'],
        ['Security review', 'Operations', 'Completed', 100, '2026-10-12', 'Sam Khan'],
        ['Team directory', 'Design & development', 'Completed', 100, '2026-11-13', 'Jordan Davis'],
        ['Release checklist', 'Operations', 'Completed', 100, '2026-01-14', 'Morgan Lee'],
        ['Support inbox', 'Operations', 'Completed', 100, '2026-02-15', 'Alex Kim'],
        ['Pricing study', 'Product strategy', 'Completed', 100, '2026-03-16', 'Taylor Reed'],
        ['Icon library', 'Visual design system', 'Completed', 100, '2026-04-17', 'Sam Khan'],
        ['Status page', 'Operations', 'Completed', 100, '2026-05-18', 'Jordan Davis'],
        ['Data cleanup', 'Data', 'Completed', 100, '2026-06-19', 'Morgan Lee'],
        ['Newsletter launch', 'Marketing & release', 'Completed', 100, '2026-07-20', 'Alex Kim'],
        ['Access audit', 'Operations', 'Completed', 100, '2026-08-21', 'Taylor Reed'],
        ['Style guide', 'Visual design system', 'Completed', 100, '2026-09-22', 'Sam Khan'],
    ];

    /**
     * Give the user the demo projects, unless they already have some.
     */
    public function run(User $user): void
    {
        if (Project::where('user_id', $user->id)->exists()) {
            return;
        }

        foreach (self::PROJECTS as $index => [$name, $category, $status, $progress, $due, $owner]) {
            // The first project in the list is the newest one.
            Project::forceCreate([
                'created_at' => now()->subMinutes($index),
                'user_id' => $user->id,
                'name' => $name,
                'category' => $category,
                'status' => $status,
                'progress' => $progress,
                'due_date' => $due,
                'owner' => $owner,
            ]);
        }
    }
}
