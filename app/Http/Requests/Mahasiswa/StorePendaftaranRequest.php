<?php

declare(strict_types=1);

namespace App\Http\Requests\Mahasiswa;

use App\Models\Tim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $tim = Tim::find($this->integer('tim_id'));

        return $tim === null || (bool) $this->user()?->can('register', $tim);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tim_id' => ['required', 'integer', Rule::exists('tim', 'id')->whereNull('deleted_at')],
            'lomba_id' => ['required', 'integer', Rule::exists('lomba', 'id')->whereNull('deleted_at')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['tim_id' => 'tim', 'lomba_id' => 'lomba'];
    }
}
