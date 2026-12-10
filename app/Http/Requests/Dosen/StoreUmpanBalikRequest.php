<?php

declare(strict_types=1);

namespace App\Http\Requests\Dosen;

use App\Enums\UmpanBalikStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUmpanBalikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('review', $this->route('draf'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'isi' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::enum(UmpanBalikStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['isi' => 'umpan balik'];
    }
}
