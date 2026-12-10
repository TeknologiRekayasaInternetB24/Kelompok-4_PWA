<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyPendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('verify', $this->route('pendaftaran'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:setujui,tolak'],
            'catatan' => ['nullable', 'required_if:keputusan,tolak', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['catatan.required_if' => 'Alasan penolakan wajib diisi.'];
    }

    public function disetujui(): bool
    {
        return $this->validated('keputusan') === 'setujui';
    }
}
