<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('tim'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tim = $this->route('tim');

        return [
            'nama' => [
                'required', 'string', 'max:120',
                Rule::unique('tim', 'nama')->where('bidang_id', $tim->bidang_id)->whereNull('deleted_at')->ignore($tim->id),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['nama.unique' => 'Nama tim sudah dipakai di bidang ini.'];
    }
}
