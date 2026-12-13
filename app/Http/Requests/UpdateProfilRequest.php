<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'nim_nip' => ['nullable', 'string', 'max:30', 'regex:/^[0-9A-Za-z.\-]+$/', Rule::unique('users', 'nim_nip')->ignore($this->user()->id)],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'angkatan' => ['nullable', 'integer', 'min:2000', 'max:'.(now()->year + 1)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nim_nip' => 'NIM atau NIP', 'program_studi' => 'program studi'];
    }
}
