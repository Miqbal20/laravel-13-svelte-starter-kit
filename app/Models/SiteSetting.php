<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * The one row that brands the whole application.
 *
 * @property string $title
 * @property string|null $meta_description
 * @property string|null $meta_keywords
 * @property string|null $logo_path
 */
#[Fillable(['title', 'meta_description', 'meta_keywords', 'logo_path'])]
class SiteSetting extends Model
{
    /**
     * The saved settings, or unsaved defaults when nothing was saved yet.
     */
    public static function current(): self
    {
        return self::query()->first()
            ?? new self(['title' => config('app.name') === 'Laravel' ? 'Nova' : config('app.name')]);
    }

    /** A root-relative address, so it does not depend on APP_URL. */
    public function logoUrl(): ?string
    {
        return $this->logo_path === null ? null : '/storage/'.$this->logo_path;
    }
}
