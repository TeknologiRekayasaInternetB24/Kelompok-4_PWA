<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBidangLombaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('bidang')?->id;

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('bidang_lomba', 'nama')->ignore($id)],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'warna' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'departemen_pj' => ['nullable', 'string', 'max:100'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['warna.regex' => 'Warna harus berupa kode hex, contoh #536DFE.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['departemen_pj' => 'departemen penanggung jawab'];
    }
}
