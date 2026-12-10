<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\Peran;
use App\Enums\StatusAkun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('pengguna'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('pengguna')->id;

        return [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
            'nim_nip' => ['nullable', 'string', 'max:30', Rule::unique('users', 'nim_nip')->ignore($id)],
            'peran' => ['required', Rule::enum(Peran::class)],
            'status_akun' => ['required', Rule::enum(StatusAkun::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nim_nip' => 'NIM atau NIP', 'status_akun' => 'status akun'];
    }
}
