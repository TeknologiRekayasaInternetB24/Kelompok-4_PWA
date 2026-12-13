<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TahapanLomba;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class KalenderService
{
    /**
     * Data halaman jadwal: dua belas bulan setahun (kalender mini), agenda bulan yang dipilih,
     * dan agenda terdekat dari hari ini sebagai prioritas di bagian atas.
     *
     * @return array{bulan: CarbonImmutable, tahun: int, tahunSebelumnya: string, tahunBerikutnya: string, ringkasan: array<int, array{bulan: CarbonImmutable, jumlah: int, minggu: array<int, array<int, array{tanggal: CarbonImmutable, hariIni: bool, acara: Collection<int, TahapanLomba>}|null>>}>, daftar: Collection<int, TahapanLomba>, terdekat: Collection<int, TahapanLomba>}
     */
    public function tahun(?string $bulan, int $jumlahTerdekat = 4): array
    {
        $bulanDipilih = $this->parse($bulan);
        $awalTahun = $bulanDipilih->startOfYear();
        $akhirTahun = $bulanDipilih->endOfYear();

        $tahapan = TahapanLomba::query()
            ->lombaPublik()
            ->dalamRentang($awalTahun->toDateString(), $akhirTahun->toDateString())
            ->with('lomba.bidang')
            ->orderBy('mulai')
            ->get();

        $ringkasan = [];
        for ($i = 0; $i < 12; $i++) {
            $awalBulan = $awalTahun->addMonths($i);
            $ringkasan[] = [
                'bulan' => $awalBulan,
                'jumlah' => $this->dalamBulan($tahapan, $awalBulan)->count(),
                'minggu' => $this->gridMini($awalBulan, $tahapan),
            ];
        }

        return [
            'bulan' => $bulanDipilih,
            'tahun' => $bulanDipilih->year,
            'tahunSebelumnya' => $bulanDipilih->subYear()->format('Y-m'),
            'tahunBerikutnya' => $bulanDipilih->addYear()->format('Y-m'),
            'ringkasan' => $ringkasan,
            'daftar' => $this->dalamBulan($tahapan, $bulanDipilih),
            'terdekat' => $this->terdekat($jumlahTerdekat),
        ];
    }

    /**
     * @fitur Timeline 12 bulan di beranda mahasiswa: mulai bulan ini, tiap bulan berisi tahapan lomba publik.
     *
     * @return array<int, array{bulan: CarbonImmutable, acara: Collection<int, TahapanLomba>}>
     */
    public function duaBelasBulan(): array
    {
        $awal = CarbonImmutable::today()->startOfMonth();
        $akhir = $awal->addMonths(11)->endOfMonth();

        $tahapan = TahapanLomba::query()
            ->lombaPublik()
            ->dalamRentang($awal->toDateString(), $akhir->toDateString())
            ->with('lomba.bidang')
            ->orderBy('mulai')
            ->get();

        return collect(range(0, 11))
            ->map(fn (int $i): array => [
                'bulan' => $awal->addMonths($i),
                'acara' => $this->dalamBulan($tahapan, $awal->addMonths($i)),
            ])
            ->all();
    }

    /**
     * Agenda yang belum lewat (sedang berlangsung atau akan datang), paling dekat lebih dulu.
     *
     * @return Collection<int, TahapanLomba>
     */
    public function terdekat(int $jumlah): Collection
    {
        $hariIni = CarbonImmutable::today()->toDateString();

        return TahapanLomba::query()
            ->lombaPublik()
            ->where(fn ($q) => $q->whereDate('mulai', '>=', $hariIni)->orWhereDate('selesai', '>=', $hariIni))
            ->with('lomba.bidang')
            ->orderBy('mulai')
            ->limit($jumlah)
            ->get();
    }

    /**
     * Grid mini Senin-Minggu. Sel di luar bulan bernilai null supaya kalender mini tetap rapi.
     *
     * @param  Collection<int, TahapanLomba>  $tahapan
     * @return array<int, array<int, array{tanggal: CarbonImmutable, hariIni: bool, acara: Collection<int, TahapanLomba>}|null>>
     */
    private function gridMini(CarbonImmutable $awalBulan, Collection $tahapan): array
    {
        $hari = $awalBulan->startOfWeek(CarbonImmutable::MONDAY);
        $akhir = $awalBulan->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $minggu = [];

        while ($hari->lte($akhir)) {
            $baris = [];
            for ($i = 0; $i < 7; $i++) {
                $baris[] = $hari->month === $awalBulan->month ? [
                    'tanggal' => $hari,
                    'hariIni' => $hari->isToday(),
                    'acara' => $tahapan->filter(fn (TahapanLomba $t): bool => $this->terjadiPada($t, $hari))->values(),
                ] : null;
                $hari = $hari->addDay();
            }
            $minggu[] = $baris;
        }

        return $minggu;
    }

    /**
     * @param  Collection<int, TahapanLomba>  $tahapan
     * @return Collection<int, TahapanLomba>
     */
    private function dalamBulan(Collection $tahapan, CarbonImmutable $awalBulan): Collection
    {
        $awal = $awalBulan->startOfMonth();
        $akhir = $awalBulan->endOfMonth();

        return $tahapan->filter(fn (TahapanLomba $t): bool => $t->mulai->lte($akhir)
            && ($t->selesai ?? $t->mulai)->gte($awal))->values();
    }

    /**
     * Tenggat hanya ditandai pada tanggal mulai; tahapan biasa sepanjang rentangnya.
     */
    private function terjadiPada(TahapanLomba $tahapan, CarbonImmutable $hari): bool
    {
        if ($tahapan->is_tenggat || $tahapan->selesai === null) {
            return $tahapan->mulai->isSameDay($hari);
        }

        return $hari->betweenIncluded($tahapan->mulai->startOfDay(), $tahapan->selesai->endOfDay());
    }

    private function parse(?string $bulan): CarbonImmutable
    {
        if ($bulan && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            return CarbonImmutable::createFromFormat('Y-m-d', $bulan.'-01')->startOfDay();
        }

        return CarbonImmutable::today()->startOfMonth();
    }
}
