<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class InviteAnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('invite', $this->route('tim'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'identitas' => ['required', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['identitas' => 'email atau NIM'];
    }
}
