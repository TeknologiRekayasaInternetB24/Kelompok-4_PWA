<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Agenda;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class AgendaService
{
    public function __construct(private AuditService $audit) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Agenda
    {
        return $this->simpan(new Agenda, $data, 'agenda.dibuat');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Agenda $agenda, array $data): Agenda
    {
        return $this->simpan($agenda, $data, 'agenda.diubah');
    }

    public function delete(Agenda $agenda): void
    {
        DB::transaction(function () use ($agenda): void {
            $this->audit->record('agenda.dihapus', $agenda, ['nama' => $agenda->nama]);
            $agenda->delete();
        });
    }

    /**
     * Kolom waktu yang tidak dikirim dikosongkan, supaya jadwal lama hilang saat jenis jadwalnya diganti.
     *
     * @param  array<string, mixed>  $data
     */
    private function simpan(Agenda $agenda, array $data, string $aksi): Agenda
    {
        return DB::transaction(function () use ($agenda, $data, $aksi): Agenda {
            $agenda->fill([
                'nama' => $data['nama'],
                'mulai' => $data['mulai'] ?? null,
                'selesai' => $data['selesai'] ?? null,
                'bulan' => isset($data['bulan']) ? $data['bulan'].'-01' : null,
                'waktu' => $data['waktu'] ?? null,
            ])->save();
            $agenda->bidang()->sync(Arr::wrap($data['bidang'] ?? []));
            $this->audit->record($aksi, $agenda, ['nama' => $agenda->nama]);

            return $agenda;
        });
    }
}
