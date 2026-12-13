<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\AlasanHapusAkun;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @fitur Hapus akun: alasan wajib, catatan wajib untuk "alasan lain", dan ketik ulang email sebagai konfirmasi.
 */
class HapusPenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('delete', $this->route('pengguna'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan' => ['required', Rule::enum(AlasanHapusAkun::class)],
            'catatan' => ['nullable', 'required_if:alasan,'.AlasanHapusAkun::Lainnya->value, 'string', 'max:255'],
            'konfirmasi' => ['required', 'string', Rule::in([$this->route('pengguna')->email])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'konfirmasi.in' => 'Ketik email akun persis seperti yang tertulis untuk mengonfirmasi.',
            'catatan.required_if' => 'Tuliskan alasannya jika memilih alasan lain.',
        ];
    }
}
