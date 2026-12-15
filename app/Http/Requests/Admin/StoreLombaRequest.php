<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\LombaStatus;
use App\Models\BidangLomba;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @fitur Lomba dipilih dari bidang dan kategori resminya. Nama hanya diketik untuk bidang yang belum punya daftar kategori.
 */
class StoreLombaRequest extends FormRequest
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
        $kategori = BidangLomba::find($this->integer('bidang_id'))?->kategoriSah($this->route('lomba')) ?? [];

        return [
            'bidang_id' => ['required', 'integer', Rule::exists('bidang_lomba', 'id')],
            'kategori' => $kategori === [] ? ['exclude'] : ['required', 'string', Rule::in($kategori)],
            'nama' => $kategori === [] ? ['required', 'string', 'max:200'] : ['exclude'],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'jenjang' => ['nullable', 'string', 'max:50'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'syarat' => ['nullable', 'string', 'max:10000'],
            'panduan' => ['nullable', 'string', 'max:10000'],
            'link_resmi' => ['nullable', 'url:http,https', 'max:255'],
            'status' => ['required', Rule::enum(LombaStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['bidang_id' => 'bidang lomba', 'kategori' => 'kategori atau skema', 'nama' => 'nama lomba', 'link_resmi' => 'link resmi'];
    }
}
