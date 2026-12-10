<?php

use App\Enums\LombaStatus;
use App\Enums\PendaftaranStatus;
use App\Enums\Peran;
use App\Models\AuditLog;
use App\Models\Berkas;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Tim;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('private');
});

function timDanLomba(LombaStatus $status = LombaStatus::Dibuka): array
{
    $tim = Tim::factory()->create();
    $lomba = Lomba::factory()->status($status)->create(['bidang_id' => $tim->bidang_id]);

    return [$tim, $lomba];
}

function lengkapiBerkas(Pendaftaran $p): void
{
    foreach (['proposal', 'ktm'] as $jenis) {
        $p->berkas()->create([
            'jenis' => $jenis, 'nama_asli' => $jenis.'.pdf', 'path' => 'berkas/'.$jenis.'.pdf',
            'mime' => 'application/pdf', 'ukuran' => 10, 'diunggah_oleh' => $p->tim->ketua_id,
        ]);
    }
}

it('mendaftarkan tim ke lomba yang dibuka dengan status draf', function () {
    [$tim, $lomba] = timDanLomba();

    $this->actingAs($tim->ketua)->post(route('mahasiswa.pendaftaran.store'), ['tim_id' => $tim->id, 'lomba_id' => $lomba->id])
        ->assertRedirect();

    expect(Pendaftaran::first()->status)->toBe(PendaftaranStatus::Draf);
});

it('menolak pendaftaran ke lomba yang tidak dibuka', function () {
    [$tim, $lomba] = timDanLomba(LombaStatus::Ditutup);

    $this->actingAs($tim->ketua)->post(route('mahasiswa.pendaftaran.store'), ['tim_id' => $tim->id, 'lomba_id' => $lomba->id])
        ->assertSessionHasErrors('lomba_id');
});

it('mencegah satu tim mendaftar dua kali ke lomba yang sama', function () {
    [$tim, $lomba] = timDanLomba();
    Pendaftaran::factory()->create(['tim_id' => $tim->id, 'lomba_id' => $lomba->id]);

    $this->actingAs($tim->ketua)->post(route('mahasiswa.pendaftaran.store'), ['tim_id' => $tim->id, 'lomba_id' => $lomba->id])
        ->assertSessionHasErrors('lomba_id');
    expect(Pendaftaran::count())->toBe(1);
});

it('hanya ketua yang dapat mendaftarkan tim', function () {
    $anggota = buatPengguna(Peran::Mahasiswa);
    $tim = Tim::factory()->anggota($anggota)->create();
    $lomba = Lomba::factory()->create(['bidang_id' => $tim->bidang_id]);

    $this->actingAs($anggota)->post(route('mahasiswa.pendaftaran.store'), ['tim_id' => $tim->id, 'lomba_id' => $lomba->id])
        ->assertForbidden();
});

it('mengunggah berkas valid ke disk privat dengan nama acak', function () {
    $p = Pendaftaran::factory()->create();

    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.berkas.store', $p), [
        'jenis' => 'proposal',
        'berkas' => UploadedFile::fake()->create('proposal saya.pdf', 200, 'application/pdf'),
    ])->assertSessionHasNoErrors();

    $berkas = Berkas::firstOrFail();
    expect($berkas->nama_asli)->toBe('proposal saya.pdf')
        ->and($berkas->path)->not->toContain('proposal saya');
    Storage::disk('private')->assertExists($berkas->path);
});

it('menolak berkas berekstensi atau bertipe terlarang', function (UploadedFile $file) {
    $p = Pendaftaran::factory()->create();

    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.berkas.store', $p), ['jenis' => 'proposal', 'berkas' => $file])
        ->assertSessionHasErrors('berkas');
    expect(Berkas::count())->toBe(0);
})->with([
    'exe' => fn () => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
    'teks menyamar pdf' => function () {
        $path = storage_path('framework/testing/menyamar.pdf');
        @mkdir(dirname($path), 0777, true);
        file_put_contents($path, "Ini berkas teks biasa yang diberi ekstensi pdf.\n");

        return new UploadedFile($path, 'proposal.pdf', 'application/pdf', null, true);
    },
    'terlalu besar' => fn () => UploadedFile::fake()->create('besar.pdf', 20000, 'application/pdf'),
]);

it('mewajibkan berkas wajib lengkap sebelum diajukan', function () {
    $p = Pendaftaran::factory()->create();

    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.submit', $p))->assertSessionHasErrors('berkas');
    expect($p->fresh()->status)->toBe(PendaftaranStatus::Draf);

    lengkapiBerkas($p);
    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.submit', $p))->assertSessionHasNoErrors();
    expect($p->fresh()->status)->toBe(PendaftaranStatus::Diajukan)
        ->and(AuditLog::where('aksi', 'pendaftaran.diajukan')->exists())->toBeTrue();
});

it('melarang mahasiswa mengubah pendaftaran terverifikasi', function () {
    $p = Pendaftaran::factory()->status(PendaftaranStatus::Terverifikasi)->create();

    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.berkas.store', $p), [
        'jenis' => 'proposal', 'berkas' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
    ])->assertForbidden();
    $this->actingAs($p->tim->ketua)->post(route('mahasiswa.pendaftaran.submit', $p))->assertForbidden();
});

it('melarang mahasiswa membuka pendaftaran tim lain', function () {
    $p = Pendaftaran::factory()->create();

    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('mahasiswa.pendaftaran.show', $p))->assertForbidden();
    $this->actingAs($p->tim->ketua)->get(route('mahasiswa.pendaftaran.show', $p))->assertOk();
});

it('mengizinkan dosen pembimbing memverifikasi, menolak dosen lain', function () {
    $dosen = buatPengguna(Peran::Dosen);
    $tim = Tim::factory()->create(['dosen_pembimbing_id' => $dosen->id]);
    $p = Pendaftaran::factory()->status(PendaftaranStatus::Diajukan)->create(['tim_id' => $tim->id]);

    $this->actingAs(buatPengguna(Peran::Dosen))->post(route('dosen.pendaftaran.verify', $p), ['keputusan' => 'setujui'])->assertForbidden();
    $this->actingAs($dosen)->post(route('dosen.pendaftaran.verify', $p), ['keputusan' => 'setujui'])->assertSessionHasNoErrors();

    expect($p->fresh()->status)->toBe(PendaftaranStatus::Terverifikasi)
        ->and(AuditLog::where('aksi', 'pendaftaran.diverifikasi')->where('user_id', $dosen->id)->exists())->toBeTrue();
});

it('mewajibkan alasan saat admin menolak pendaftaran', function () {
    $admin = buatPengguna(Peran::Admin);
    $p = Pendaftaran::factory()->status(PendaftaranStatus::Diajukan)->create();

    $this->actingAs($admin)->post(route('admin.pendaftaran.verify', $p), ['keputusan' => 'tolak'])->assertSessionHasErrors('catatan');
    $this->actingAs($admin)->post(route('admin.pendaftaran.verify', $p), ['keputusan' => 'tolak', 'catatan' => 'KTM buram'])->assertSessionHasNoErrors();

    expect($p->fresh())->status->toBe(PendaftaranStatus::Ditolak)->catatan->toBe('KTM buram');
});

it('membatasi unduhan berkas ke anggota, pembimbing, dan admin', function () {
    $dosen = buatPengguna(Peran::Dosen);
    $tim = Tim::factory()->create(['dosen_pembimbing_id' => $dosen->id]);
    $p = Pendaftaran::factory()->create(['tim_id' => $tim->id]);
    Storage::disk('private')->put('berkas/x.pdf', '%PDF-1.4');
    $berkas = $p->berkas()->create(['jenis' => 'proposal', 'nama_asli' => 'x.pdf', 'path' => 'berkas/x.pdf', 'mime' => 'application/pdf', 'ukuran' => 8, 'diunggah_oleh' => $tim->ketua_id]);

    $this->actingAs(buatPengguna(Peran::Mahasiswa))->get(route('berkas.download', $berkas))->assertForbidden();
    $this->actingAs(buatPengguna(Peran::Dosen))->get(route('berkas.download', $berkas))->assertForbidden();
    $this->actingAs($tim->ketua)->get(route('berkas.download', $berkas))->assertOk()->assertDownload('x.pdf');
    $this->actingAs($dosen)->get(route('berkas.download', $berkas))->assertOk();
    $this->actingAs(buatPengguna(Peran::Admin))->get(route('berkas.download', $berkas))->assertOk();
});

it('mengekspor rekap pendaftaran ke CSV', function () {
    Pendaftaran::factory()->create();

    $response = $this->actingAs(buatPengguna(Peran::Admin))->get(route('admin.pendaftaran.export'));
    $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    expect($response->streamedContent())->toContain('Lomba,Tahun,Bidang,Tim');
});
