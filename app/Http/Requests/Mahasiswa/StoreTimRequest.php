<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use App\Models\Tim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Tim::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'required', 'string', 'max:120',
                Rule::unique('tim', 'nama')->where('bidang_id', $this->integer('bidang_id'))->whereNull('deleted_at'),
            ],
            'bidang_id' => ['required', 'integer', Rule::exists('bidang_lomba', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['nama.unique' => 'Nama tim sudah dipakai di bidang ini.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nama' => 'nama tim', 'bidang_id' => 'bidang'];
    }
}
