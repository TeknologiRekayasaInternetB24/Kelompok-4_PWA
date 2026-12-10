<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectPenggunaRequest extends FormRequest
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
            'alasan' => ['nullable', 'string', 'max:500'],
        ];
    }
}
