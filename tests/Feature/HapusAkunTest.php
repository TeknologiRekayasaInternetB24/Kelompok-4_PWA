<?php

use App\Enums\Peran;
use App\Models\AuditLog;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * @fitur Hapus akun (Super Admin)
 */
function hapusAkun(User $pelaku, User $target, array $isian = [])
{
    return test()->actingAs($pelaku)->delete(route('admin.pengguna.destroy', $target), array_merge([
        'alasan' => 'lulus',
        'konfirmasi' => $target->email,
    ], $isian));
}

it('menghapus akun dengan alasan dan menghapus KTM serta fotonya', function () {
    Storage::fake(config('aksara.berkas.disk'));
    Storage::disk(config('aksara.berkas.disk'))->put('ktm/a.jpg', 'x');
    $super = buatPengguna(Peran::SuperAdmin);
    $alumni = buatPengguna(Peran::Mahasiswa, ['ktm_path' => 'ktm/a.jpg']);

    hapusAkun($super, $alumni)->assertRedirect(route('admin.pengguna.index'));

    $terhapus = User::withTrashed()->find($alumni->id);
    expect($terhapus->trashed())->toBeTrue()
        ->and($terhapus->alasan_hapus->value)->toBe('lulus')
        ->and($terhapus->dihapus_oleh)->toBe($super->id)
        ->and($terhapus->ktm_path)->toBeNull()
        ->and(AuditLog::where('aksi', 'akun.dihapus')->exists())->toBeTrue();
    Storage::disk(config('aksara.berkas.disk'))->assertMissing('ktm/a.jpg');
});

it('hanya super admin yang bisa menghapus akun', function () {
    $target = buatPengguna(Peran::Mahasiswa);

    hapusAkun(buatPengguna(Peran::Admin), $target)->assertForbidden();

    expect($target->fresh()->trashed())->toBeFalse();
});

it('menolak tanpa konfirmasi email yang tepat atau tanpa catatan untuk alasan lain', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $target = buatPengguna(Peran::Dosen);

    hapusAkun($super, $target, ['konfirmasi' => 'salah@pens.ac.id'])->assertSessionHasErrors('konfirmasi');
    hapusAkun($super, $target, ['alasan' => 'lainnya'])->assertSessionHasErrors('catatan');

    expect($target->fresh()->trashed())->toBeFalse();
});

it('tidak bisa menghapus akun sendiri', function () {
    $super = buatPengguna(Peran::SuperAdmin);

    hapusAkun($super, $super)->assertSessionHasErrors('alasan');

    expect($super->fresh()->trashed())->toBeFalse();
});

it('menahan penghapusan dosen yang masih membimbing tim aktif', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $dosen = buatPengguna(Peran::Dosen);
    Tim::factory()->create(['dosen_pembimbing_id' => $dosen->id]);

    hapusAkun($super, $dosen, ['alasan' => 'pindah_tugas'])->assertSessionHasErrors('alasan');

    expect($dosen->fresh()->trashed())->toBeFalse();
});

it('menampilkan akun terhapus di filter dan bisa memulihkannya', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $target = buatPengguna(Peran::Mahasiswa, ['nama' => 'Alumni Lama']);
    hapusAkun($super, $target);

    $this->actingAs($super)->get(route('admin.pengguna.index', ['status' => 'terhapus']))
        ->assertOk()->assertSee('Alumni Lama')->assertSee('Sudah lulus');

    $this->actingAs($super)->post(route('admin.pengguna.restore', $target))->assertSessionHas('success');

    expect($target->fresh()->trashed())->toBeFalse()
        ->and($target->fresh()->alasan_hapus)->toBeNull();
});

it('akun terhapus tidak bisa login', function () {
    $super = buatPengguna(Peran::SuperAdmin);
    $target = buatPengguna(Peran::Mahasiswa, ['password' => 'rahasia123']);
    hapusAkun($super, $target);
    auth()->logout();

    $this->post('/login', ['email' => $target->email, 'password' => 'rahasia123'])->assertSessionHasErrors();
    $this->assertGuest();
});
