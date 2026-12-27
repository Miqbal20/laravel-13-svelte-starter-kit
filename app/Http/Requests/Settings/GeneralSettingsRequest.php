<?php

namespace App\Http\Requests\Settings;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class GeneralSettingsRequest extends FormRequest
{
    /**
     * @return array<string, array<int, ValidationRule|File|string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            // No SVG: it can carry script and would be served from this site.
            'logo' => ['nullable', File::types(['png', 'jpg', 'jpeg', 'webp'])->max(1024)],
            'remove_logo' => ['boolean'],
        ];
    }
}
