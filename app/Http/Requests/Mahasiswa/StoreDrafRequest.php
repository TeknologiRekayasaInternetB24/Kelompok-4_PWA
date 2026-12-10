<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class StoreDrafRequest extends FormRequest
{
    protected $errorBag = 'draf';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('uploadDraf', $this->route('tim'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ekstensi = config('aksara.draf.ekstensi');

        return [
            'judul' => ['required', 'string', 'max:200'],
            'bimbingan_id' => ['nullable', 'integer', Rule::exists('bimbingan', 'id')->where('tim_id', $this->route('tim')->id)],
            'berkas' => ['required', File::types($ekstensi)->extensions($ekstensi)->max((int) config('aksara.draf.maks_kb'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['berkas' => 'berkas draf', 'bimbingan_id' => 'jadwal bimbingan'];
    }
}
