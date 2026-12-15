<?php

use App\Enums\Peran;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\BidangLomba;
use App\Models\Lomba;
use Database\Seeders\AgendaSeeder;

beforeEach(function () {
    $this->travelTo('2026-12-14');
    $this->actingAs(buatPengguna(Peran::SuperAdmin));
});

it('menambah agenda lalu menampilkannya di bulannya', function () {
    $bidang = BidangLomba::factory()->count(2)->create();

    $this->post(route('admin.agenda.store'), ['nama' => 'Kelas Proposal', 'jadwal' => 'tanggal', 'mulai' => '2027-02-27', 'selesai' => '2027-03-01', 'bidang' => $bidang->modelKeys()])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.agenda.index', ['tahun' => 2027]));

    expect(Agenda::sole()->bidang)->toHaveCount(2)
        ->and(AuditLog::where('aksi', 'agenda.dibuat')->exists())->toBeTrue();
    $this->get(route('admin.agenda.index', ['tahun' => 2027]))->assertSee(['Kelas Proposal', '27 Februari 2027 sampai 01 Maret 2027']);
    $this->get('/')->assertSee(['Kelas Proposal', 'Februari 2027, 1 kegiatan', 'Maret 2027, 1 kegiatan', 'April 2027, 0 kegiatan']);
    $this->get('/kalender?bulan=2027-03')->assertSee('Kelas Proposal');
});

it('mengosongkan jadwal lama saat agenda diubah menjadi menyusul', function () {
    $agenda = Agenda::factory()->create(['nama' => 'Bedah Karya', 'mulai' => '2027-01-10']);
    $this->get('/')->assertSee('Bedah Karya');

    $this->put(route('admin.agenda.update', $agenda), ['nama' => 'Bedah Karya', 'jadwal' => 'menyusul', 'mulai' => '2027-01-10'])
        ->assertSessionHasNoErrors();

    expect($agenda->fresh()->jenisJadwal())->toBe('menyusul');
    $this->get('/')->assertDontSee('Bedah Karya');
    $this->get(route('admin.agenda.index'))->assertSee(['Jadwal menyusul', 'Bedah Karya']);
});

it('menyimpan agenda yang baru diketahui bulannya', function () {
    $this->post(route('admin.agenda.store'), ['nama' => 'Sosialisasi', 'jadwal' => 'bulan', 'bulan' => '2027-01', 'waktu' => 'Awal Januari 2027'])
        ->assertSessionHasNoErrors();

    expect(Agenda::sole())->mulai->toBeNull()->labelWaktu()->toBe('Awal Januari 2027');
    $this->get('/')->assertSee('Awal Januari 2027, tanggal menyusul');
});

it('menolak jadwal agenda yang tidak lengkap atau terbalik', function (array $isian, string $galat) {
    $this->post(route('admin.agenda.store'), ['nama' => 'Uji', ...$isian])->assertSessionHasErrors($galat);

    expect(Agenda::count())->toBe(0);
})->with([
    'tanpa tanggal' => [['jadwal' => 'tanggal'], 'mulai'],
    'tanggal terbalik' => [['jadwal' => 'tanggal', 'mulai' => '2027-01-10', 'selesai' => '2027-01-09'], 'selesai'],
    'tanpa bulan' => [['jadwal' => 'bulan'], 'bulan'],
    'bulan salah format' => [['jadwal' => 'bulan', 'bulan' => 'Januari'], 'bulan'],
    'bidang tidak ada' => [['jadwal' => 'menyusul', 'bidang' => [999]], 'bidang.0'],
]);

it('menghapus agenda dan menolak penghapusan bidang yang masih memakainya', function () {
    $bidang = BidangLomba::factory()->create();
    $agenda = Agenda::factory()->create();
    $agenda->bidang()->attach($bidang);

    $this->delete(route('admin.bidang.destroy', $bidang))->assertSessionHasErrors('bidang');
    $this->delete(route('admin.agenda.destroy', $agenda))->assertRedirect();
    $this->delete(route('admin.bidang.destroy', $bidang))->assertSessionHasNoErrors();

    expect(Agenda::count())->toBe(0)->and(BidangLomba::count())->toBe(0);
});

it('menampilkan jadwal lomba di halaman agenda dan menu Agenda menggantikan Lomba', function () {
    $lomba = Lomba::factory()->create(['nama' => 'KMIPN Hackathon']);
    $lomba->tahapan()->create(['nama_tahap' => 'Batas proposal', 'mulai' => '2026-12-20', 'urutan' => 1]);

    $this->get(route('admin.agenda.index'))->assertOk()
        ->assertSee(['Batas proposal', 'jadwal KMIPN Hackathon', route('admin.lomba.show', $lomba)])
        ->assertDontSee('href="'.route('admin.lomba.index').'"', false);
    $this->get(route('admin.bidang.index'))->assertSee('href="'.route('admin.lomba.index').'"', false);
});

it('tidak menimpa agenda yang sudah diubah admin saat seeder dijalankan lagi', function () {
    Agenda::factory()->create(['nama' => 'Agenda Admin']);
    $this->seed(AgendaSeeder::class);

    expect(Agenda::pluck('nama')->all())->toBe(['Agenda Admin']);
});
