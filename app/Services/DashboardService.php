<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\LombaStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\Bimbingan;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\TahapanLomba;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Ringkasan data untuk dashboard tiap peran.
 */
class DashboardService
{
    public function __construct(
        private TimService $tim,
        private PendaftaranService $pendaftaran,
        private PembinaanService $pembinaan,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function mahasiswa(User $user): array
    {
        $pendaftaran = $this->pendaftaran->milikMahasiswa($user);
        $lombaIds = $pendaftaran->pluck('lomba_id')->unique();

        return [
            'tim' => $this->tim->milikMahasiswa($user),
            'undangan' => $this->tim->undanganMenunggu($user),
            'pendaftaran' => $pendaftaran,
            'tenggat' => TahapanLomba::tenggat()->mendatang()
                ->when($lombaIds->isNotEmpty(), fn (Builder $q) => $q->whereIn('lomba_id', $lombaIds), fn (Builder $q) => $q->lombaPublik())
                ->with('lomba.bidang')->limit(5)->get(),
            'bimbingan' => Bimbingan::mendatang()->whereHas('tim', fn (Builder $t) => $t->milikAnggota($user))->with(['tim', 'dosen'])->limit(5)->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function dosen(User $dosen): array
    {
        $tim = $this->tim->binaanDosen($dosen);

        return [
            'tim' => $tim,
            'drafMenunggu' => $this->pembinaan->drafMenungguDosen($dosen),
            'pendaftaranMenunggu' => Pendaftaran::timBinaan($dosen)->status(PendaftaranStatus::Diajukan->value)->with(['tim', 'lomba'])->latest()->get(),
            'bimbingan' => Bimbingan::mendatang()->where('dosen_id', $dosen->id)->with('tim')->limit(5)->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function admin(): array
    {
        return [
            'statistik' => [
                'mahasiswa' => User::berperan(Peran::Mahasiswa)->status(StatusAkun::Aktif)->count(),
                'dosen' => User::berperan(Peran::Dosen)->status(StatusAkun::Aktif)->count(),
                'lombaDibuka' => Lomba::where('status', LombaStatus::Dibuka->value)->count(),
                'tim' => Tim::count(),
            ],
            'akunMenunggu' => User::status(StatusAkun::Menunggu)->latest()->limit(5)->get(),
            'jumlahAkunMenunggu' => User::status(StatusAkun::Menunggu)->count(),
            'pendaftaranMenunggu' => Pendaftaran::status(PendaftaranStatus::Diajukan->value)->with(['tim', 'lomba'])->latest('diajukan_pada')->limit(5)->get(),
            'jumlahPendaftaranMenunggu' => Pendaftaran::status(PendaftaranStatus::Diajukan->value)->count(),
            'rekapStatus' => Pendaftaran::query()->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status'),
            'tenggat' => TahapanLomba::tenggat()->mendatang()->with('lomba.bidang')->limit(6)->get(),
        ];
    }
}
