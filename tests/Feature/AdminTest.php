<?php

use App\Enums\LombaStatus;
use App\Enums\Peran;
use App\Enums\StatusAkun;
use App\Models\AuditLog;
use App\Models\BidangLomba;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\User;
use Database\Seeders\AgendaSeeder;
use Database\Seeders\BidangLombaSeeder;

it('menyetujui permintaan akun dengan menetapkan peran dan mencatat log', function () {
    $admin = buatPengguna(Peran::Admin);
    $calon = User::factory()->menunggu()->create(['peran_diminta' => 'dosen']);

    $this->actingAs($admin)->post(route('admin.pengguna.approve', $calon), ['peran' => 'dosen'])->assertSessionHasNoErrors();

    $calon->refresh();
    expect($calon->status_akun)->toBe(StatusAkun::Aktif)
        ->and($calon->hasRole('dosen'))->toBeTrue()
        ->and($calon->disetujui_oleh)->toBe($admin->id)
        ->and(AuditLog::where('aksi', 'akun.disetujui')->exists())->toBeTrue();
});

it('menolak permintaan akun menjadi nonaktif', function () {
    $calon = User::factory()->menunggu()->create();

    $this->actingAs(buatPengguna(Peran::Admin))->post(route('admin.pengguna.reject', $calon), ['alasan' => 'Bukan mahasiswa PENS']);

    expect($calon->fresh()->status_akun)->toBe(StatusAkun::Nonaktif)
        ->and(AuditLog::where('aksi', 'akun.ditolak')->first()->detail['alasan'])->toBe('Bukan mahasiswa PENS');
});

it('melarang admin menetapkan peran super admin', function () {
    $calon = User::factory()->menunggu()->create();

    $this->actingAs(buatPengguna(Peran::Admin))->post(route('admin.pengguna.approve', $calon), ['peran' => 'super_admin'])
        ->assertSessionHasErrors('peran');
    expect($calon->fresh()->hasRole('super_admin'))->toBeFalse();
});

it('melarang admin mengubah akun super admin', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $admin = buatPengguna(Peran::Admin);

    $this->actingAs($admin)->get(route('admin.pengguna.edit', $super))->assertForbidden();
    $this->actingAs($admin)->put(route('admin.pengguna.update', $super), [
        'nama' => 'X', 'email' => $super->email, 'peran' => 'mahasiswa', 'status_akun' => 'nonaktif',
    ])->assertForbidden();

    expect($super->fresh()->hasRole('super_admin'))->toBeTrue();
});

it('mengizinkan super admin mengubah peran dan mencatatnya', function () {
    $user = buatPengguna(Peran::Mahasiswa);

    $this->actingAs(buatPengguna(Peran::SuperAdmin))->put(route('admin.pengguna.update', $user), [
        'nama' => $user->nama, 'email' => $user->email, 'peran' => 'admin', 'status_akun' => 'aktif',
    ])->assertRedirect(route('admin.pengguna.index'));

    expect($user->fresh()->hasRole('admin'))->toBeTrue()
        ->and(AuditLog::where('aksi', 'akun.peran_diubah')->exists())->toBeTrue();
});

it('membuat lomba dengan slug unik dan mencatat perubahan status', function () {
    $admin = buatPengguna(Peran::Admin);
    $bidang = BidangLomba::factory()->create();
    $data = ['bidang_id' => $bidang->id, 'nama' => 'Lomba Baru', 'tahun' => 2026, 'deskripsi' => 'Desk', 'status' => 'draf'];

    $this->actingAs($admin)->post(route('admin.lomba.store'), $data)->assertRedirect();
    $this->actingAs($admin)->post(route('admin.lomba.store'), $data)->assertRedirect();

    expect(Lomba::pluck('slug')->all())->toBe(['lomba-baru-2026', 'lomba-baru-2026-2']);

    $lomba = Lomba::first();
    $this->actingAs($admin)->put(route('admin.lomba.update', $lomba), [...$data, 'status' => 'dibuka']);
    expect($lomba->fresh()->status)->toBe(LombaStatus::Dibuka)
        ->and(AuditLog::where('aksi', 'lomba.status_diubah')->exists())->toBeTrue();
});

it('menambah tahapan lomba dengan validasi tanggal', function () {
    $admin = buatPengguna(Peran::Admin);
    $lomba = Lomba::factory()->create();

    $this->actingAs($admin)->post(route('admin.lomba.tahapan.store', $lomba), ['nama_tahap' => 'Tutup', 'mulai' => '2026-12-10', 'selesai' => '2026-12-01'])
        ->assertSessionHasErrorsIn('tahapan', 'selesai');

    $this->actingAs($admin)->post(route('admin.lomba.tahapan.store', $lomba), ['nama_tahap' => 'Tutup', 'mulai' => '2026-12-10', 'is_tenggat' => '1'])
        ->assertSessionHasNoErrors();
    expect($lomba->tahapan()->first()->is_tenggat)->toBeTrue();
});

it('memvalidasi warna bidang sebagai hex', function () {
    $admin = buatPengguna(Peran::Admin);

    $this->actingAs($admin)->post(route('admin.bidang.store'), ['nama' => 'Baru', 'warna' => 'merah', 'urutan' => 1])->assertSessionHasErrors('warna');
    $this->actingAs($admin)->post(route('admin.bidang.store'), ['nama' => 'Baru', 'warna' => '#abcdef', 'urutan' => 1])->assertSessionHasNoErrors();

    expect(BidangLomba::where('slug', 'baru')->value('warna'))->toBe('#ABCDEF');
});

it('menjadwalkan pengumuman di masa depan tanpa tampil publik', function () {
    $this->actingAs(buatPengguna(Peran::Admin))->post(route('admin.pengumuman.store'), [
        'judul' => 'Pengumuman Nanti', 'isi' => 'Isi', 'terbit_pada' => now()->addDays(2)->format('Y-m-d H:i'),
    ])->assertRedirect();

    $this->get('/pengumuman')->assertDontSee('Pengumuman Nanti');
});

it('mencegah penghapusan lomba yang sudah memiliki pendaftaran', function () {
    $p = Pendaftaran::factory()->create();

    $this->actingAs(buatPengguna(Peran::Admin))->delete(route('admin.lomba.destroy', $p->lomba))->assertSessionHasErrors('lomba');
    expect(Lomba::count())->toBe(1);
});

it('menyusun nama lomba dari bidang dan kategori resmi', function () {
    $admin = buatPengguna(Peran::Admin);
    $bidang = BidangLomba::factory()->create(['nama' => 'KMIPN', 'slug' => 'kmipn']);
    $data = ['bidang_id' => $bidang->id, 'kategori' => 'Hackathon', 'nama' => 'Nama Sembarang', 'tahun' => 2026, 'deskripsi' => 'Desk', 'status' => 'draf'];

    $this->actingAs($admin)->post(route('admin.lomba.store'), $data)->assertSessionHasNoErrors();
    expect(Lomba::sole())->nama->toBe('KMIPN Hackathon')->kategori->toBe('Hackathon');

    $this->actingAs($admin)->put(route('admin.lomba.update', Lomba::sole()), [...$data, 'kategori' => 'E-Government'])->assertSessionHasNoErrors();
    expect(Lomba::sole()->nama)->toBe('KMIPN E-Government');
});

it('menolak kategori lomba yang kosong atau milik bidang lain', function (?string $kategori) {
    $bidang = BidangLomba::factory()->create(['nama' => 'KMIPN', 'slug' => 'kmipn']);

    $this->actingAs(buatPengguna(Peran::Admin))
        ->post(route('admin.lomba.store'), ['bidang_id' => $bidang->id, 'kategori' => $kategori, 'nama' => 'X', 'tahun' => 2026, 'deskripsi' => 'Desk', 'status' => 'draf'])
        ->assertSessionHasErrors('kategori');

    expect(Lomba::count())->toBe(0);
})->with([null, 'Kota Cerdas']);

it('mempertahankan nama lomba lama selama kategorinya tidak diganti', function () {
    $bidang = BidangLomba::factory()->create(['nama' => 'KMIPN', 'slug' => 'kmipn']);
    $lomba = Lomba::factory()->for($bidang, 'bidang')->create(['nama' => 'Lomba Lama', 'kategori' => 'Lomba Lama']);

    $this->actingAs(buatPengguna(Peran::Admin))
        ->put(route('admin.lomba.update', $lomba), ['bidang_id' => $bidang->id, 'kategori' => 'Lomba Lama', 'tahun' => $lomba->tahun, 'deskripsi' => 'Baru', 'status' => 'dibuka'])
        ->assertSessionHasNoErrors();

    expect($lomba->fresh())->nama->toBe('Lomba Lama')->deskripsi->toBe('Baru');
});

it('menampilkan lomba, agenda, dan dosen pembina di bidangnya', function () {
    $this->seed([BidangLombaSeeder::class, AgendaSeeder::class]);
    $lomba = Lomba::factory()->for(BidangLomba::firstWhere('slug', 'kmipn'), 'bidang')->create(['nama' => 'KMIPN Hackathon']);
    $this->actingAs(buatPengguna(Peran::Admin));

    $this->get(route('admin.bidang.index'))->assertOk()
        ->assertSee(['KMIPN Hackathon', 'Sosialisasi Gemastik dan KMIPN', 'Irianti', 'Agenda untuk semua bidang']);
    $this->get(route('admin.lomba.show', $lomba))->assertOk()
        ->assertSee(['Sosialisasi Gemastik dan KMIPN', 'Bantuan Kompetisi', 'Irianti'])
        ->assertDontSee('Liga Mawapres');
});

it('mempertahankan slug bidang saat namanya diganti', function () {
    $bidang = BidangLomba::factory()->create(['nama' => 'Olivia', 'slug' => 'olivia']);

    $this->actingAs(buatPengguna(Peran::Admin))
        ->put(route('admin.bidang.update', $bidang), ['nama' => 'OLIVIA XI', 'warna' => '#CF7DFF', 'urutan' => 1])
        ->assertSessionHasNoErrors();

    expect($bidang->fresh())->nama->toBe('OLIVIA XI')->slug->toBe('olivia');
});
