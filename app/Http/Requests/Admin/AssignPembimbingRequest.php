<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignPembimbingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('assignPembimbing', $this->route('tim'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'dosen_pembimbing_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['dosen_pembimbing_id' => 'dosen pembimbing'];
    }
}
