<?php

declare(strict_types=1);

namespace App\Http\Requests\Dosen;

use App\Enums\BimbinganStatus;
use App\Enums\BimbinganTipe;
use App\Models\Tim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBimbinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        $bimbingan = $this->route('bimbingan');
        if ($bimbingan) {
            return (bool) $this->user()?->can('update', $bimbingan);
        }

        $tim = Tim::find($this->integer('tim_id'));

        return $tim === null || (bool) $this->user()?->can('schedule', $tim);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'jadwal' => ['required', 'date'],
            'tipe' => ['required', Rule::enum(BimbinganTipe::class)],
            'lokasi_atau_link' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];

        if ($this->route('bimbingan')) {
            $rules['status'] = ['required', Rule::enum(BimbinganStatus::class)];
        } else {
            $rules['tim_id'] = ['required', 'integer', Rule::exists('tim', 'id')->where('dosen_pembimbing_id', $this->user()->id)->whereNull('deleted_at')];
            $rules['jadwal'][] = 'after:now';
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['tim_id' => 'tim', 'lokasi_atau_link' => 'lokasi atau tautan'];
    }
}
