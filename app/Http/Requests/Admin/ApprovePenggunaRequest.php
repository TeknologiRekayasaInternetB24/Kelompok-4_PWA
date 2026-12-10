<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Peran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApprovePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('approve', $this->route('pengguna'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'peran' => ['required', Rule::enum(Peran::class)],
        ];
    }
}
