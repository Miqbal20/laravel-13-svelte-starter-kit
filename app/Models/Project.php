<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $category
 * @property ProjectStatus $status
 * @property int $progress
 * @property Carbon $due_date
 * @property string $owner
 */
#[Fillable(['user_id', 'name', 'category', 'status', 'progress', 'due_date', 'owner'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * The shape the pages work with.
     *
     * @return array{id: int, name: string, category: string, status: string, progress: int, due: string, owner: string}
     */
    public function toCard(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'status' => $this->status->value,
            'progress' => $this->progress,
            'due' => $this->due_date->format('Y-m-d'),
            'owner' => $this->owner,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ProjectStatus::class,
            'progress' => 'integer',
            'due_date' => 'date',
        ];
    }
}
