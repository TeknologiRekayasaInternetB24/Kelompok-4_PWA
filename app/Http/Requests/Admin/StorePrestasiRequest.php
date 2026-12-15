<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\BidangLomba;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * @fitur Arsip prestasi: kategori mengikuti daftar resmi bidangnya (config aksara.kategori_lomba), jenis dan ukuran media mengikuti config/aksara.php bagian juara.
 */
class StorePrestasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ditampilkan' => $this->boolean('ditampilkan'),
            'hapus_media' => $this->boolean('hapus_media'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $media = $this->file('media');
        $jenis = $media instanceof UploadedFile && $media->isValid() && str_starts_with((string) $media->getMimeType(), 'video/') ? 'video' : 'foto';
        $ekstensi = config("aksara.juara.{$jenis}.ekstensi");

        $kategori = BidangLomba::find($this->integer('bidang_id'))?->kategoriSah($this->route('prestasi')) ?? [];

        return [
            'bidang_id' => ['required', 'integer', Rule::exists('bidang_lomba', 'id')],
            'kategori' => $kategori === [] ? ['nullable', 'string', 'max:120'] : ['required', 'string', Rule::in($kategori)],
            'tim_id' => ['nullable', 'integer', Rule::exists('tim', 'id')],
            'peringkat' => ['required', 'string', 'max:60'],
            'tahun' => ['required', 'integer', 'min:2000', 'max:'.now()->year],
            'judul_karya' => ['nullable', 'string', 'max:200'],
            'ditampilkan' => ['boolean'],
            'hapus_media' => ['boolean'],
            'media' => ['nullable', File::types($ekstensi)->extensions($ekstensi)->max((int) config("aksara.juara.{$jenis}.maks_kb"))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['bidang_id' => 'bidang lomba', 'kategori' => 'kategori atau skema', 'tim_id' => 'tim', 'judul_karya' => 'judul karya', 'media' => 'foto atau video'];
    }
}
