<?php

namespace App\Http\Requests\Settings;

use App\Models\BlockedIp;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BlockIpRequest extends FormRequest
{
    /**
     * @return array<string, array<int, ValidationRule|Closure|string>>
     */
    public function rules(): array
    {
        return [
            'ip_address' => [
                'bail',
                'required',
                'ip',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (BlockedIp::normalize((string) $value) === BlockedIp::normalize((string) $this->ip())) {
                        $fail(__('You cannot block the address you are using now.'));
                    }
                },
            ],
        ];
    }
}
