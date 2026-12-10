<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('pendaftaran'));
    }

    /**
     * Validasi berdasarkan MIME hasil deteksi server dan ekstensi.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ekstensi = config('aksara.berkas.ekstensi');

        return [
            'jenis' => ['required', Rule::in(array_keys(config('aksara.berkas.jenis')))],
            'berkas' => [
                'required',
                File::types($ekstensi)->extensions($ekstensi)->max((int) config('aksara.berkas.maks_kb')),
                'mimetypes:'.implode(',', config('aksara.berkas.mime')),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['jenis' => 'jenis berkas'];
    }
}
