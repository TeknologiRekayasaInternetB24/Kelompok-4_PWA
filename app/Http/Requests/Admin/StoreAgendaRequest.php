<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @fitur Agenda: jadwal berupa tanggal pasti, bulannya saja, atau menyusul. Isian milik pilihan lain diabaikan.
 */
class StoreAgendaRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:150'],
            'bidang' => ['nullable', 'array'],
            'bidang.*' => ['integer', Rule::exists('bidang_lomba', 'id')],
            'jadwal' => ['required', Rule::in(['tanggal', 'bulan', 'menyusul'])],
            'mulai' => ['exclude_unless:jadwal,tanggal', 'required', 'date_format:Y-m-d', 'after_or_equal:2000-01-01', 'before:2101-01-01'],
            'selesai' => ['exclude_unless:jadwal,tanggal', 'nullable', 'date_format:Y-m-d', 'after_or_equal:mulai', 'before:2101-01-01'],
            'bulan' => ['exclude_unless:jadwal,bulan', 'required', 'date_format:Y-m', 'after_or_equal:2000-01', 'before:2101-01'],
            'waktu' => ['exclude_unless:jadwal,bulan', 'nullable', 'string', 'max:60'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['bulan.date_format' => 'Bulan ditulis dengan format tahun-bulan, contoh 2027-01.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nama' => 'nama agenda', 'mulai' => 'tanggal mulai', 'selesai' => 'tanggal selesai', 'waktu' => 'keterangan waktu'];
    }
}
