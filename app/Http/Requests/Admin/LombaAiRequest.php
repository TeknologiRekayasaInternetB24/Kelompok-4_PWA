<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @fitur Masukan tombol AI di form lomba. `judul` adalah kategori resmi terpilih atau nama lomba yang diketik.
 */
class LombaAiRequest extends FormRequest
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
        return [
            'judul' => ['required', 'string', 'max:200'],
            'bidang_id' => ['nullable', 'integer', Rule::exists('bidang_lomba', 'id')],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
