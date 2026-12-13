<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Services\PengaturanService;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @fitur Pengaturan sistem: validasi form, aturannya dibangkitkan dari PengaturanService::DEFINISI.
 */
class UpdatePengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manageSettings', User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return app(PengaturanService::class)->aturanValidasi();
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $service = app(PengaturanService::class);

        return collect(PengaturanService::DEFINISI)
            ->mapWithKeys(fn (array $definisi, string $kunci): array => [$service->namaField($kunci) => mb_strtolower($definisi['label'])])
            ->all();
    }
}
