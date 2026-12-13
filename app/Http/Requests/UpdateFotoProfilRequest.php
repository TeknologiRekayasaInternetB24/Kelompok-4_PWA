<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

/**
 * @fitur Foto profil: hanya gambar, ukuran dan jenis mengikuti config/aksara.php bagian foto.
 */
class UpdateFotoProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) config('aksara.privasi.foto_profil');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $ekstensi = config('aksara.foto.ekstensi');

        return [
            'foto' => ['required', File::image()->types($ekstensi)->extensions($ekstensi)->max((int) config('aksara.foto.maks_kb')),
                Rule::dimensions()->minWidth(96)->minHeight(96)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['foto' => 'foto profil'];
    }
}
