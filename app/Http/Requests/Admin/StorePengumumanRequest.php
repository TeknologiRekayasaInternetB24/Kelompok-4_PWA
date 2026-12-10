<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['disematkan' => $this->boolean('disematkan')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:20000'],
            'lomba_id' => ['nullable', 'integer', Rule::exists('lomba', 'id')->whereNull('deleted_at')],
            'terbit_pada' => ['nullable', 'date'],
            'disematkan' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['lomba_id' => 'lomba terkait', 'terbit_pada' => 'tanggal terbit'];
    }
}
