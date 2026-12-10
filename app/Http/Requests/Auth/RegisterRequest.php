<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\Enums\Peran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Permintaan akun. Field peran sebenarnya tidak pernah diterima dari form.
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')],
            'nim_nip' => ['required', 'string', 'max:30', 'regex:/^[0-9A-Za-z.\-]+$/', Rule::unique('users', 'nim_nip')],
            'peran_diminta' => ['required', Rule::in(array_keys(Peran::dapatDiminta()))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nim_nip' => 'NIM atau NIP',
            'peran_diminta' => 'peran yang diminta',
        ];
    }
}
