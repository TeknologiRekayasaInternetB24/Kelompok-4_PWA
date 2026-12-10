<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TahapanLomba;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class KalenderService
{
    /**
     * Susun grid bulan (Senin sebagai awal minggu) beserta tahapan lomba publik.
     *
     * @return array{bulan: CarbonImmutable, sebelumnya: string, berikutnya: string, minggu: array<int, array<int, array{tanggal: CarbonImmutable, bulanIni: bool, hariIni: bool, acara: Collection<int, TahapanLomba>}>>, daftar: Collection<int, TahapanLomba>}
     */
    public function bulan(?string $bulan): array
    {
        $awalBulan = $this->parse($bulan);
        $awalGrid = $awalBulan->startOfWeek(CarbonImmutable::MONDAY);
        $akhirGrid = $awalBulan->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $tahapan = TahapanLomba::query()
            ->lombaPublik()
            ->dalamRentang($awalGrid->toDateString(), $akhirGrid->toDateString())
            ->with('lomba.bidang')
            ->orderBy('mulai')
            ->get();

        $minggu = [];
        $hari = $awalGrid;
        while ($hari->lte($akhirGrid)) {
            $baris = [];
            for ($i = 0; $i < 7; $i++) {
                $baris[] = [
                    'tanggal' => $hari,
                    'bulanIni' => $hari->month === $awalBulan->month,
                    'hariIni' => $hari->isToday(),
                    'acara' => $tahapan->filter(fn (TahapanLomba $t): bool => $this->terjadiPada($t, $hari))->values(),
                ];
                $hari = $hari->addDay();
            }
            $minggu[] = $baris;
        }

        return [
            'bulan' => $awalBulan,
            'sebelumnya' => $awalBulan->subMonth()->format('Y-m'),
            'berikutnya' => $awalBulan->addMonth()->format('Y-m'),
            'minggu' => $minggu,
            'daftar' => $tahapan->filter(fn (TahapanLomba $t): bool => $t->mulai->month === $awalBulan->month
                || ($t->selesai && $t->selesai->month === $awalBulan->month))->values(),
        ];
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
